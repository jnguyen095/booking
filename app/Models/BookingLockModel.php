<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingLockModel extends Model
{
    protected $table            = 'booking_locks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'lock_token', 'court_id', 'booking_date', 'start_time', 'end_time',
        'locked_by_phone', 'expires_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = '';

    /**
     * Finds active (non-expired) locks for a court/date overlapping a time range.
     */
    public function findActiveOverlapping(int $courtId, string $date, string $startTime, string $endTime, ?string $excludeToken = null): array
    {
        $builder = $this->where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->where('start_time <', $endTime)
            ->where('end_time >', $startTime);

        if ($excludeToken !== null) {
            $builder->where('lock_token !=', $excludeToken);
        }

        return $builder->findAll();
    }

    public function purgeExpired(): int
    {
        return $this->where('expires_at <=', date('Y-m-d H:i:s'))->delete() ? $this->db->affectedRows() : 0;
    }
}
