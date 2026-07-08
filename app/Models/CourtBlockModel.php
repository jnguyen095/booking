<?php

namespace App\Models;

use CodeIgniter\Model;

class CourtBlockModel extends Model
{
    protected $table            = 'court_blocks';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'court_id', 'booking_date', 'start_time', 'end_time', 'reason_type', 'reason', 'created_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'court_id'     => 'required|integer',
        'booking_date' => 'required|valid_date[Y-m-d]',
        'start_time'   => 'required',
        'end_time'     => 'required',
        'reason_type'  => 'permit_empty|in_list[maintenance,tournament,private_event,cleaning,other]',
    ];

    /**
     * Finds blocks for a court/date overlapping the given time range.
     */
    public function findOverlapping(int $courtId, string $date, string $startTime, string $endTime): array
    {
        return $this->where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('start_time <', $endTime)
            ->where('end_time >', $startTime)
            ->findAll();
    }
}
