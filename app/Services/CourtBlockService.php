<?php

namespace App\Services;

use App\Repositories\CourtBlockRepository;
use App\Repositories\CourtRepository;

/**
 * Module 10 - Court Blocking. Managers can block a court for maintenance,
 * tournaments, private events, or cleaning. Blocked slots are unavailable
 * for booking (Business Rule #7: court maintenance overrides all bookings).
 */
class CourtBlockService
{
    protected CourtBlockRepository $blocks;
    protected CourtRepository $courts;

    public function __construct()
    {
        $this->blocks = new CourtBlockRepository();
        $this->courts = new CourtRepository();
    }

    /**
     * @return array{success: bool, message: string, block?: array, conflicting_bookings?: array}
     */
    public function createBlock(array $input): array
    {
        $courtId   = (int) $input['court_id'];
        $date      = $input['booking_date'];
        $startTime = $input['start_time'];
        $endTime   = $input['end_time'];

        $court = $this->courts->find($courtId);
        if (! $court) {
            return ['success' => false, 'message' => 'Không tìm thấy sân.'];
        }

        $db = db_connect();
        $db->transStart();

        $conflictingBookings = (new \App\Repositories\BookingRepository())->findOverlappingForUpdate($courtId, $date, $startTime, $endTime);

        $blockId = $this->blocks->create([
            'court_id'    => $courtId,
            'booking_date' => $date,
            'start_time'  => $startTime,
            'end_time'    => $endTime,
            'reason_type' => $input['reason_type'] ?? 'maintenance',
            'reason'      => $input['reason'] ?? null,
            'created_by'  => $input['created_by'] ?? null,
        ]);

        $db->transComplete();

        if (! $blockId || $db->transStatus() === false) {
            return ['success' => false, 'message' => 'Không thể chặn sân: ' . implode(' ', $this->blocks->errors())];
        }

        return [
            'success'               => true,
            'message'               => $conflictingBookings !== []
                ? 'Đã chặn sân. Lưu ý: có ' . count($conflictingBookings) . ' đặt sân hiện có trùng với khoảng thời gian này, cần xem xét/hủy.'
                : 'Chặn sân thành công.',
            'block'                 => $this->blocks->find($blockId),
            'conflicting_bookings'  => $conflictingBookings,
        ];
    }

    public function deleteBlock(int $id): bool
    {
        return $this->blocks->delete($id);
    }

    public function find(int $id): ?array
    {
        return $this->blocks->find($id);
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        return $this->blocks->paginate($perPage, $filters);
    }
}
