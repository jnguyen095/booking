<?php

namespace App\Models;

use CodeIgniter\Model;

class RecurringBookingModel extends Model
{
    protected $table            = 'recurring_bookings';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'customer_id', 'court_id', 'frequency', 'day_of_week', 'start_date', 'end_date',
        'start_time', 'end_time', 'status', 'created_by',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'customer_id' => 'required|integer',
        'court_id'    => 'required|integer',
        'frequency'   => 'required|in_list[daily,weekly,monthly]',
        'start_date'  => 'required|valid_date[Y-m-d]',
        'end_date'    => 'required|valid_date[Y-m-d]',
        'start_time'  => 'required',
        'end_time'    => 'required',
    ];
}
