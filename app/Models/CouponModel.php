<?php

namespace App\Models;

use CodeIgniter\Model;

class CouponModel extends Model
{
    protected $table            = 'coupons';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'code', 'type', 'value', 'usage_limit', 'used_count',
        'applicable_courts', 'expiration_date', 'status',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'code'   => 'required|max_length[50]|is_unique[coupons.code,id,{id}]',
        'type'   => 'required|in_list[percent,fixed]',
        'value'  => 'required|decimal|greater_than[0]',
        'status' => 'permit_empty|in_list[active,inactive]',
    ];

    public function findValidByCode(string $code): ?array
    {
        $coupon = $this->where('code', $code)->where('status', 'active')->first();

        if (! $coupon) {
            return null;
        }

        if (! empty($coupon['expiration_date']) && $coupon['expiration_date'] < date('Y-m-d')) {
            return null;
        }

        if ($coupon['usage_limit'] !== null && $coupon['used_count'] >= $coupon['usage_limit']) {
            return null;
        }

        $coupon['applicable_courts'] = $coupon['applicable_courts'] ? json_decode((string) $coupon['applicable_courts'], true) : null;

        return $coupon;
    }
}
