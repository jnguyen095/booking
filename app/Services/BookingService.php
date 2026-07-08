<?php

namespace App\Services;

use App\Models\BookingModel;
use App\Repositories\BookingLockRepository;
use App\Repositories\BookingRepository;
use App\Repositories\CourtBlockRepository;
use App\Repositories\CourtRepository;
use App\Repositories\CustomerRepository;

/**
 * Module 5 - Booking System, and the primary enforcement point for
 * Module 9 - Concurrency Protection (Business Rule #14: the system must
 * never allow double booking, even under concurrent requests).
 *
 * Every booking mutation runs inside a single database transaction. Overlap
 * checks against `bookings`, `court_blocks` and `booking_locks` all use
 * `SELECT ... FOR UPDATE`, so two concurrent requests for the same slot are
 * serialized by MySQL's row locks: the second request blocks until the first
 * commits or rolls back, then re-checks and safely rejects the conflict.
 */
class BookingService
{
    protected BookingRepository $bookings;
    protected BookingLockRepository $locks;
    protected CourtBlockRepository $blocks;
    protected CourtRepository $courts;
    protected CustomerRepository $customers;
    protected PricingService $pricing;
    protected BookingNumberService $numbers;
    protected SettingService $settings;
    protected CouponService $coupons;

    public function __construct()
    {
        $this->bookings  = new BookingRepository();
        $this->locks     = new BookingLockRepository();
        $this->blocks    = new CourtBlockRepository();
        $this->courts    = new CourtRepository();
        $this->customers = new CustomerRepository();
        $this->pricing   = new PricingService();
        $this->numbers   = new BookingNumberService();
        $this->settings  = new SettingService();
        $this->coupons   = new CouponService();
    }

    /**
     * Creates a new booking. Used by both the guest booking flow (source=guest)
     * and the admin "create booking for walk-in/phone customer" flow (source=admin).
     *
     * @param array{
     *   court_id:int, booking_date:string, start_time:string, end_time:string,
     *   name:string, phone:string, email?:?string, notes?:?string,
     *   lock_token?:?string, source?:string, coupon_code?:?string,
     *   created_by?:?int, status?:string
     * } $input
     *
     * @return array{success: bool, message: string, booking?: array, conflicts?: array}
     */
    public function createBooking(array $input, bool $allowOverride = false): array
    {
        $courtId   = (int) $input['court_id'];
        $date      = $input['booking_date'];
        $startTime = $this->normalizeTime($input['start_time']);
        $endTime   = $this->normalizeTime($input['end_time']);
        $source    = $input['source'] ?? 'guest';

        $preCheck = $this->validateSlotRules($date, $startTime, $endTime);
        if (! $preCheck['success']) {
            return $preCheck;
        }

        $db = db_connect();
        $db->transStart();

        $court = $this->courts->find($courtId);
        if (! $court) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Sân đã chọn không tồn tại.'];
        }
        if ($court['status'] === 'disabled') {
            $db->transComplete();

            return ['success' => false, 'message' => 'Sân này đã ngừng hoạt động và không thể đặt.'];
        }
        if ($court['status'] === 'maintenance') {
            $db->transComplete();

            return ['success' => false, 'message' => 'Sân này đang bảo trì và không thể đặt.'];
        }

        // Business Rule #7: court maintenance / blocks override all bookings, no override possible.
        if ($this->blocks->findOverlappingForUpdate($courtId, $date, $startTime, $endTime) !== []) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Khung giờ này đã bị chặn (bảo trì/sự kiện) và không khả dụng.'];
        }

        $conflicts = $this->bookings->findOverlappingForUpdate($courtId, $date, $startTime, $endTime);
        if ($conflicts !== [] && ! $allowOverride) {
            $db->transComplete();

            return [
                'success'   => false,
                'message'   => 'Khung giờ này không còn khả dụng.',
                'conflicts' => $conflicts,
            ];
        }

        // Guest flow: the slot must still be held by this client's lock token,
        // unless we are overriding, in which case any competing lock is moot.
        if ($source === 'guest' && ! empty($input['lock_token']) && ! $allowOverride) {
            $lock = $this->locks->findByToken($input['lock_token']);
            $lockValid = $lock
                && (int) $lock['court_id'] === $courtId
                && $lock['booking_date'] === $date
                && $lock['start_time'] === $startTime
                && $lock['end_time'] === $endTime
                && $lock['expires_at'] > date('Y-m-d H:i:s');

            if (! $lockValid) {
                $db->transComplete();

                return ['success' => false, 'message' => 'Thời gian giữ chỗ của bạn đã hết hạn. Vui lòng chọn lại khung giờ.'];
            }
        }

        $customer = $this->customers->findOrCreateByPhone(
            trim($input['phone']),
            trim($input['name']),
            $input['email'] ?? null,
            $input['notes'] ?? null
        );

        if (! empty($customer['is_blacklisted'])) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Không thể hoàn tất đặt sân này. Vui lòng liên hệ cơ sở để được hỗ trợ.'];
        }

        $priceResult = $this->pricing->calculate($courtId, $date, $startTime, $endTime);
        $subtotal    = $priceResult['subtotal'];

        $discount = 0.0;
        $couponId = null;
        if (! empty($input['coupon_code'])) {
            $couponResult = $this->coupons->apply($input['coupon_code'], $courtId, $subtotal);
            if ($couponResult['success']) {
                $discount = $couponResult['discount'];
                $couponId = $couponResult['coupon_id'];
            }
        }

        $total = max(0, $subtotal - $discount);
        $bookingNo = $this->numbers->generate($date);

        $bookingId = $this->bookings->create([
            'booking_no'   => $bookingNo,
            'customer_id'  => $customer['id'],
            'court_id'     => $courtId,
            'booking_date' => $date,
            'start_time'   => $startTime,
            'end_time'     => $endTime,
            'duration'     => $priceResult['duration_hours'],
            'price'        => $priceResult['average_price_per_hour'],
            'subtotal'     => $subtotal,
            'discount'     => $discount,
            'coupon_id'    => $couponId,
            'total'        => $total,
            'status'       => $input['status'] ?? 'confirmed',
            'notes'        => $input['notes'] ?? null,
            'source'       => $source,
            'created_by'   => $input['created_by'] ?? null,
            'is_recurring' => ! empty($input['recurring_id']) ? 1 : 0,
            'recurring_id' => $input['recurring_id'] ?? null,
            'conflict_overridden' => ($conflicts !== [] && $allowOverride) ? 1 : 0,
        ]);

        if (! $bookingId) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Không thể tạo đặt sân: ' . implode(' ', $this->bookings->errors())];
        }

        if ($couponId) {
            $this->coupons->recordUsage($couponId);
        }

        if (! empty($input['lock_token'])) {
            $this->locks->deleteByToken($input['lock_token']);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return ['success' => false, 'message' => 'Đã xảy ra lỗi cơ sở dữ liệu khi tạo đặt sân. Vui lòng thử lại.'];
        }

        return [
            'success' => true,
            'message' => 'Xác nhận đặt sân thành công.',
            'booking' => $this->bookings->findWithDetails($bookingId),
        ];
    }

    /**
     * Business-rule validation that doesn't require row locks (date/time sanity,
     * opening hours, duration limits, advance booking window).
     */
    protected function validateSlotRules(string $date, string $startTime, string $endTime): array
    {
        $today = date('Y-m-d');
        if ($date < $today) {
            return ['success' => false, 'message' => 'Ngày đặt sân không được ở trong quá khứ.'];
        }

        if ($date === $today && $startTime <= date('H:i:s')) {
            return ['success' => false, 'message' => 'Giờ đặt sân không được ở trong quá khứ.'];
        }

        if ($endTime <= $startTime) {
            return ['success' => false, 'message' => 'Giờ kết thúc phải sau giờ bắt đầu.'];
        }

        $openingTime = $this->settings->get('opening_time', '06:00') . ':00';
        $closingTime = $this->settings->get('closing_time', '22:00') . ':00';
        if ($startTime < $openingTime || $endTime > $closingTime) {
            return ['success' => false, 'message' => "Chỉ được đặt sân trong khoảng từ {$this->settings->get('opening_time')} đến {$this->settings->get('closing_time')}."];
        }

        $durationMinutes = (strtotime("1970-01-01 {$endTime}") - strtotime("1970-01-01 {$startTime}")) / 60;
        $min = $this->settings->getInt('min_booking_duration_minutes');
        $max = $this->settings->getInt('max_booking_duration_minutes');
        if ($durationMinutes < $min) {
            return ['success' => false, 'message' => "Thời lượng đặt sân tối thiểu là {$min} phút."];
        }
        if ($durationMinutes > $max) {
            return ['success' => false, 'message' => "Thời lượng đặt sân tối đa là {$max} phút."];
        }

        $advanceDays = $this->settings->getInt('advance_booking_days');
        $maxDate     = date('Y-m-d', strtotime("+{$advanceDays} days"));
        if ($date > $maxDate) {
            return ['success' => false, 'message' => "Chỉ có thể đặt sân trước tối đa {$advanceDays} ngày."];
        }

        return ['success' => true, 'message' => 'OK'];
    }

    public function updateBooking(int $bookingId, array $input, bool $allowOverride = false): array
    {
        $existing = $this->bookings->find($bookingId);
        if (! $existing) {
            return ['success' => false, 'message' => 'Không tìm thấy đặt sân.'];
        }

        $courtId   = (int) ($input['court_id'] ?? $existing['court_id']);
        $date      = $input['booking_date'] ?? $existing['booking_date'];
        $startTime = $this->normalizeTime($input['start_time'] ?? $existing['start_time']);
        $endTime   = $this->normalizeTime($input['end_time'] ?? $existing['end_time']);

        $preCheck = $this->validateSlotRules($date, $startTime, $endTime);
        if (! $preCheck['success']) {
            return $preCheck;
        }

        $db = db_connect();
        $db->transStart();

        $court = $this->courts->find($courtId);
        if (! $court || $court['status'] === 'disabled') {
            $db->transComplete();

            return ['success' => false, 'message' => 'Sân đã chọn hiện không khả dụng.'];
        }

        if ($this->blocks->findOverlappingForUpdate($courtId, $date, $startTime, $endTime) !== []) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Khung giờ này đã bị chặn và không khả dụng.'];
        }

        $conflicts = $this->bookings->findOverlappingForUpdate($courtId, $date, $startTime, $endTime, $bookingId);
        if ($conflicts !== [] && ! $allowOverride) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Khung giờ này trùng với một đặt sân khác.', 'conflicts' => $conflicts];
        }

        $priceResult = $this->pricing->calculate($courtId, $date, $startTime, $endTime);
        $total       = max(0, $priceResult['subtotal'] - (float) $existing['discount']);

        $updated = $this->bookings->update($bookingId, [
            'court_id'     => $courtId,
            'booking_date' => $date,
            'start_time'   => $startTime,
            'end_time'     => $endTime,
            'duration'     => $priceResult['duration_hours'],
            'price'        => $priceResult['average_price_per_hour'],
            'subtotal'     => $priceResult['subtotal'],
            'total'        => $total,
            'notes'        => $input['notes'] ?? $existing['notes'],
            'status'       => $input['status'] ?? $existing['status'],
            'conflict_overridden' => ($conflicts !== [] && $allowOverride) ? 1 : $existing['conflict_overridden'],
        ]);

        $db->transComplete();

        if (! $updated || $db->transStatus() === false) {
            return ['success' => false, 'message' => 'Không thể cập nhật đặt sân.'];
        }

        return ['success' => true, 'message' => 'Cập nhật đặt sân thành công.', 'booking' => $this->bookings->findWithDetails($bookingId)];
    }

    public function cancelBooking(int $bookingId, ?string $reason = null): array
    {
        $booking = $this->bookings->find($bookingId);
        if (! $booking) {
            return ['success' => false, 'message' => 'Không tìm thấy đặt sân.'];
        }
        if (in_array($booking['status'], [BookingModel::STATUS_CANCELLED, BookingModel::STATUS_COMPLETED], true)) {
            return ['success' => false, 'message' => 'Không thể hủy đặt sân này.'];
        }

        $this->bookings->update($bookingId, [
            'status'              => BookingModel::STATUS_CANCELLED,
            'cancelled_at'        => date('Y-m-d H:i:s'),
            'cancellation_reason' => $reason,
        ]);

        return ['success' => true, 'message' => 'Hủy đặt sân thành công.'];
    }

    /**
     * Guest-initiated cancellation (Module 13). Enforces the configurable
     * cancellation cutoff time (Business Rule #10).
     */
    public function cancelBookingAsGuest(string $bookingNo, string $phone, ?string $reason = null): array
    {
        $booking = $this->bookings->findByBookingNo($bookingNo);
        if (! $booking) {
            return ['success' => false, 'message' => 'Không tìm thấy đặt sân.'];
        }

        $customer = $this->customers->find((int) $booking['customer_id']);
        if (! $customer || $customer['phone'] !== trim($phone)) {
            return ['success' => false, 'message' => 'Mã đặt sân và số điện thoại không khớp.'];
        }

        if (in_array($booking['status'], [BookingModel::STATUS_CANCELLED, BookingModel::STATUS_COMPLETED, BookingModel::STATUS_EXPIRED], true)) {
            return ['success' => false, 'message' => 'Đặt sân này không thể hủy được nữa.'];
        }

        $cutoffHours   = $this->settings->getInt('cancellation_cutoff_hours');
        $bookingStart  = strtotime($booking['booking_date'] . ' ' . $booking['start_time']);
        $cutoffSeconds = $cutoffHours * 3600;

        if ($bookingStart - time() < $cutoffSeconds) {
            return ['success' => false, 'message' => "Việc hủy đặt sân phải được thực hiện trước ít nhất {$cutoffHours} giờ so với giờ đặt sân."];
        }

        return $this->cancelBooking((int) $booking['id'], $reason);
    }

    public function checkIn(int $bookingId): array
    {
        $booking = $this->bookings->find($bookingId);
        if (! $booking || ! in_array($booking['status'], [BookingModel::STATUS_PENDING, BookingModel::STATUS_CONFIRMED], true)) {
            return ['success' => false, 'message' => 'Chỉ có thể nhận sân đối với đặt sân đã xác nhận.'];
        }

        $this->bookings->update($bookingId, [
            'status'        => BookingModel::STATUS_CHECKED_IN,
            'checked_in_at' => date('Y-m-d H:i:s'),
        ]);

        return ['success' => true, 'message' => 'Khách hàng đã nhận sân.'];
    }

    public function checkOut(int $bookingId): array
    {
        $booking = $this->bookings->find($bookingId);
        if (! $booking || $booking['status'] !== BookingModel::STATUS_CHECKED_IN) {
            return ['success' => false, 'message' => 'Chỉ có thể trả sân đối với đặt sân đã nhận sân.'];
        }

        $this->bookings->update($bookingId, [
            'status'         => BookingModel::STATUS_COMPLETED,
            'checked_out_at' => date('Y-m-d H:i:s'),
        ]);

        return ['success' => true, 'message' => 'Khách hàng đã trả sân. Đặt sân hoàn thành.'];
    }

    public function findByBookingNoAndPhone(string $bookingNo, string $phone): ?array
    {
        $booking = $this->bookings->findByBookingNo($bookingNo);
        if (! $booking) {
            return null;
        }

        $customer = $this->customers->find((int) $booking['customer_id']);
        if (! $customer || $customer['phone'] !== trim($phone)) {
            return null;
        }

        return $this->bookings->findWithDetails((int) $booking['id']);
    }

    public function expireStaleBookings(): int
    {
        $minutes = (new SettingService())->getInt('pending_booking_expiry_minutes') ?: 15;

        return $this->bookings->expirePendingBookings($minutes);
    }

    protected function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time . ':00' : $time;
    }
}
