<?php

namespace App\Models;

use CodeIgniter\Model;

/**
 * Backing store for atomic, gap-free per-day booking number counters.
 * Rows are locked with SELECT ... FOR UPDATE by BookingNumberService.
 */
class BookingSequenceModel extends Model
{
    protected $table            = 'booking_sequences';
    protected $primaryKey       = 'booking_date';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $useTimestamps    = false;

    protected $allowedFields = ['booking_date', 'last_number'];
}
