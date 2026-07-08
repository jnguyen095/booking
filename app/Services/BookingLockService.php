<?php

namespace App\Services;

use App\Repositories\BookingLockRepository;
use App\Repositories\BookingRepository;
use App\Repositories\CourtBlockRepository;
use App\Repositories\CourtRepository;
use Config\Booking as BookingConfig;

/**
 * Module 9 - Concurrency Protection. Places a short-lived hold on a
 * court/date/time slot while a guest customer fills in their details, so a
 * second customer cannot simultaneously book the same slot. All conflict
 * checks run inside a single DB transaction with FOR UPDATE row locks.
 */
class BookingLockService
{
    protected BookingLockRepository $locks;
    protected BookingRepository $bookings;
    protected CourtBlockRepository $blocks;
    protected CourtRepository $courts;
    protected int $lockMinutes;

    public function __construct()
    {
        $this->locks    = new BookingLockRepository();
        $this->bookings = new BookingRepository();
        $this->blocks   = new CourtBlockRepository();
        $this->courts   = new CourtRepository();

        $config            = config(BookingConfig::class);
        $this->lockMinutes = $config->lockDurationMinutes;
    }

    /**
     * @return array{success: bool, message: string, lock_token?: string, expires_at?: string}
     */
    public function hold(int $courtId, string $date, string $startTime, string $endTime, string $phone): array
    {
        $normalizedStart = strlen($startTime) === 5 ? $startTime . ':00' : $startTime;

        $today = date('Y-m-d');
        if ($date < $today || ($date === $today && $normalizedStart <= date('H:i:s'))) {
            return ['success' => false, 'message' => 'Khung giờ này đã qua. Vui lòng chọn khung giờ sắp tới.'];
        }

        $db = db_connect();
        $db->transStart();

        $court = $this->courts->find($courtId);
        if (! $court || $court['status'] !== 'active') {
            $db->transComplete();

            return ['success' => false, 'message' => 'Sân này hiện không khả dụng để đặt.'];
        }

        if ($this->blocks->findOverlappingForUpdate($courtId, $date, $startTime, $endTime) !== []) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Khung giờ này đã bị chặn và không khả dụng.'];
        }

        if ($this->bookings->findOverlappingForUpdate($courtId, $date, $startTime, $endTime) !== []) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Khung giờ này vừa được người khác đặt. Vui lòng chọn khung giờ khác.'];
        }

        if ($this->locks->findActiveOverlappingForUpdate($courtId, $date, $startTime, $endTime) !== []) {
            $db->transComplete();

            return ['success' => false, 'message' => 'Khung giờ này đang được khách hàng khác giữ chỗ. Vui lòng thử lại sau ít phút.'];
        }

        $token     = bin2hex(random_bytes(24));
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$this->lockMinutes} minutes"));

        $this->locks->create([
            'lock_token'       => $token,
            'court_id'         => $courtId,
            'booking_date'     => $date,
            'start_time'       => $startTime,
            'end_time'         => $endTime,
            'locked_by_phone'  => $phone,
            'expires_at'       => $expiresAt,
        ]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return ['success' => false, 'message' => 'Không thể giữ khung giờ này ngay lúc này. Vui lòng thử lại.'];
        }

        return [
            'success'    => true,
            'message'    => 'Slot reserved. Please complete your booking within ' . $this->lockMinutes . ' minutes.',
            'lock_token' => $token,
            'expires_at' => $expiresAt,
        ];
    }

    public function release(string $token): void
    {
        $this->locks->deleteByToken($token);
    }

    public function purgeExpired(): int
    {
        return $this->locks->purgeExpired();
    }
}
