<?php

namespace App\Repositories;

use App\Models\BookingLockModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;

/**
 * Data access for temporary booking locks (Module 9). A lock reserves a
 * court/date/time slot for `booking.lockDurationMinutes` (default 5) while a
 * guest customer is filling in their details, preventing another customer
 * from booking the same slot in the meantime.
 */
class BookingLockRepository
{
    protected BookingLockModel $model;
    protected ConnectionInterface|BaseConnection $db;

    public function __construct()
    {
        $this->model = new BookingLockModel();
        $this->db    = db_connect();
    }

    /**
     * Locks and returns any active (non-expired) locks overlapping the slot.
     * MUST be called inside a transaction.
     */
    public function findActiveOverlappingForUpdate(int $courtId, string $date, string $startTime, string $endTime, ?string $excludeToken = null): array
    {
        $sql = 'SELECT * FROM booking_locks
                WHERE court_id = ?
                  AND booking_date = ?
                  AND expires_at > ?
                  AND start_time < ?
                  AND end_time > ?';
        $params = [$courtId, $date, date('Y-m-d H:i:s'), $endTime, $startTime];

        if ($excludeToken !== null) {
            $sql .= ' AND lock_token != ?';
            $params[] = $excludeToken;
        }

        $sql .= ' FOR UPDATE';

        return $this->db->query($sql, $params)->getResultArray();
    }

    /**
     * Read-only listing of active locks for a court on a given date, used to
     * render the availability grid (Module 6). Not locked - purely informational.
     */
    public function activeForCourtAndDate(int $courtId, string $date): array
    {
        return $this->model
            ->where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->findAll();
    }

    public function create(array $data): int|false
    {
        return $this->model->insert($data, true);
    }

    public function findByToken(string $token): ?array
    {
        return $this->model->where('lock_token', $token)->first() ?: null;
    }

    public function deleteByToken(string $token): bool
    {
        return (bool) $this->model->where('lock_token', $token)->delete();
    }

    public function purgeExpired(): int
    {
        return $this->model->purgeExpired();
    }
}
