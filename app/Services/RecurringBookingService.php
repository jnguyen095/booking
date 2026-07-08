<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Repositories\CourtBlockRepository;
use App\Repositories\RecurringBookingRepository;

/**
 * Module 8 - Recurring Booking. Generates every occurrence for a recurring
 * series (daily/weekly/monthly), validates each occurrence for conflicts,
 * and lets the manager skip conflicting dates or force-create all of them.
 * Guest customers cannot create recurring bookings (SRS: optional/configurable,
 * enforced at the controller/route level for the admin-only endpoint).
 */
class RecurringBookingService
{
    protected RecurringBookingRepository $recurring;
    protected BookingRepository $bookings;
    protected CourtBlockRepository $blocks;
    protected BookingService $bookingService;

    public function __construct()
    {
        $this->recurring      = new RecurringBookingRepository();
        $this->bookings       = new BookingRepository();
        $this->blocks         = new CourtBlockRepository();
        $this->bookingService = new BookingService();
    }

    /**
     * @return list<string> Y-m-d dates
     */
    public function generateOccurrenceDates(string $frequency, string $startDate, string $endDate, ?int $dayOfWeek = null): array
    {
        $dates = [];
        $start = new \DateTimeImmutable($startDate);
        $end   = new \DateTimeImmutable($endDate);

        if ($start > $end) {
            return [];
        }

        switch ($frequency) {
            case 'daily':
                for ($d = $start; $d <= $end; $d = $d->modify('+1 day')) {
                    $dates[] = $d->format('Y-m-d');
                }
                break;

            case 'weekly':
                $targetDow = $dayOfWeek ?? (int) $start->format('w');
                $d = $start;
                // advance to the first matching day-of-week
                while ((int) $d->format('w') !== $targetDow) {
                    $d = $d->modify('+1 day');
                }
                for (; $d <= $end; $d = $d->modify('+7 days')) {
                    $dates[] = $d->format('Y-m-d');
                }
                break;

            case 'monthly':
                $dayOfMonth = (int) $start->format('j');
                $d = $start;
                while ($d <= $end) {
                    $candidate = $d->format('Y-m') . '-' . str_pad((string) min($dayOfMonth, (int) $d->format('t')), 2, '0', STR_PAD_LEFT);
                    $candidateDate = new \DateTimeImmutable($candidate);
                    if ($candidateDate >= $start && $candidateDate <= $end) {
                        $dates[] = $candidateDate->format('Y-m-d');
                    }
                    $d = $d->modify('first day of next month');
                }
                break;
        }

        return $dates;
    }

    /**
     * Read-only conflict preview for every occurrence, so the manager can
     * review before committing (Module 8: "Display all conflicts").
     */
    public function validateOccurrences(int $courtId, array $dates, string $startTime, string $endTime): array
    {
        $results = [];

        foreach ($dates as $date) {
            $conflictBooking = $this->bookings->forCourtAndDate($courtId, $date);
            $hasBookingConflict = array_filter(
                $conflictBooking,
                static fn ($b) => $b['start_time'] < $endTime && $b['end_time'] > $startTime
            );

            $blocks = $this->blocks->findOverlapping($courtId, $date, $startTime, $endTime);

            $conflict = $hasBookingConflict !== [] || $blocks !== [];

            $results[] = [
                'date'     => $date,
                'conflict' => $conflict,
                'reason'   => $blocks !== [] ? 'Sân đang bị chặn vào thời điểm này' : ($hasBookingConflict !== [] ? 'Trùng với một đặt sân hiện có' : null),
            ];
        }

        return $results;
    }

    /**
     * Creates the recurring series and one booking per non-conflicting
     * occurrence (or all occurrences if $forceOverride is true).
     *
     * @return array{success: bool, message: string, created: int, skipped: int, failures: array}
     */
    public function createRecurring(array $input, bool $skipConflicts = true, bool $forceOverride = false): array
    {
        $courtId   = (int) $input['court_id'];
        $frequency = $input['frequency'];
        $startDate = $input['start_date'];
        $endDate   = $input['end_date'];
        $startTime = $input['start_time'];
        $endTime   = $input['end_time'];
        $dayOfWeek = $input['day_of_week'] ?? null;

        $dates = $this->generateOccurrenceDates($frequency, $startDate, $endDate, $dayOfWeek);
        if ($dates === []) {
            return ['success' => false, 'message' => 'Không có lượt lặp nào được tạo cho khoảng thời gian đã chọn.', 'created' => 0, 'skipped' => 0, 'failures' => []];
        }

        $preview = $this->validateOccurrences($courtId, $dates, $startTime, $endTime);

        $recurringId = $this->recurring->create([
            'customer_id' => $input['customer_id'],
            'court_id'    => $courtId,
            'frequency'   => $frequency,
            'day_of_week' => $dayOfWeek,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
            'start_time'  => $startTime,
            'end_time'    => $endTime,
            'created_by'  => $input['created_by'] ?? null,
        ]);

        if (! $recurringId) {
            return ['success' => false, 'message' => 'Không thể tạo chuỗi đặt sân định kỳ.', 'created' => 0, 'skipped' => 0, 'failures' => $this->recurring->errors()];
        }

        $created  = 0;
        $skipped  = 0;
        $failures = [];

        foreach ($preview as $occurrence) {
            if ($occurrence['conflict'] && $skipConflicts && ! $forceOverride) {
                $skipped++;
                continue;
            }

            $result = $this->bookingService->createBooking([
                'court_id'     => $courtId,
                'booking_date' => $occurrence['date'],
                'start_time'   => $startTime,
                'end_time'     => $endTime,
                'name'         => $input['name'],
                'phone'        => $input['phone'],
                'email'        => $input['email'] ?? null,
                'notes'        => $input['notes'] ?? null,
                'source'       => 'admin',
                'created_by'   => $input['created_by'] ?? null,
                'recurring_id' => $recurringId,
            ], $occurrence['conflict'] && $forceOverride);

            if ($result['success']) {
                $created++;
            } else {
                $failures[] = ['date' => $occurrence['date'], 'message' => $result['message']];
            }
        }

        return [
            'success'  => true,
            'message'  => "Đã tạo đặt sân định kỳ: {$created} lượt đã đặt, {$skipped} lượt bị bỏ qua.",
            'created'  => $created,
            'skipped'  => $skipped,
            'failures' => $failures,
        ];
    }

    public function cancelSeries(int $recurringId, bool $cancelFutureBookingsOnly = true): array
    {
        $this->recurring->update($recurringId, ['status' => 'cancelled']);

        return ['success' => true, 'message' => 'Đã hủy chuỗi đặt sân định kỳ. Các đặt sân hiện có vẫn giữ nguyên trừ khi bị hủy riêng lẻ.'];
    }
}
