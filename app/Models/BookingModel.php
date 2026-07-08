<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table            = 'bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;

    protected $allowedFields = [
        'booking_no', 'customer_id', 'court_id', 'booking_date', 'start_time', 'end_time',
        'duration', 'price', 'subtotal', 'discount', 'coupon_id', 'total', 'status',
        'notes', 'source', 'is_recurring', 'recurring_id', 'created_by', 'conflict_overridden',
        'checked_in_at', 'checked_out_at', 'cancelled_at', 'cancellation_reason',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public const STATUS_PENDING    = 'pending';
    public const STATUS_CONFIRMED  = 'confirmed';
    public const STATUS_CHECKED_IN = 'checked_in';
    public const STATUS_COMPLETED  = 'completed';
    public const STATUS_CANCELLED  = 'cancelled';
    public const STATUS_EXPIRED    = 'expired';

    public const ACTIVE_STATUSES = [self::STATUS_PENDING, self::STATUS_CONFIRMED, self::STATUS_CHECKED_IN];

    protected $validationRules = [
        'customer_id'  => 'required|integer',
        'court_id'     => 'required|integer',
        'booking_date' => 'required|valid_date[Y-m-d]',
        'start_time'   => 'required',
        'end_time'     => 'required',
        'status'       => 'permit_empty|in_list[pending,confirmed,checked_in,completed,cancelled,expired]',
    ];

    /**
     * Finds any bookings for a court/date that overlap the given time range
     * and are still in an "active" (non-cancelled, non-expired) status.
     * Used inside a locked transaction to guarantee no double booking.
     */
    public function findOverlapping(int $courtId, string $date, string $startTime, string $endTime, ?int $excludeId = null): array
    {
        $builder = $this->where('court_id', $courtId)
            ->where('booking_date', $date)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->where('start_time <', $endTime)
            ->where('end_time >', $startTime);

        if ($excludeId !== null) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->findAll();
    }

    public function findByBookingNo(string $bookingNo): ?array
    {
        return $this->where('booking_no', $bookingNo)->first();
    }
}
