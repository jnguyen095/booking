<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('coupons')->countAllResults() > 0) {
            return;
        }

        $coupons = [
            ['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10, 'usage_limit' => 100, 'expiration_date' => date('Y-m-d', strtotime('+6 months'))],
            ['code' => 'SAVE50K',   'type' => 'fixed',   'value' => 50000, 'usage_limit' => 50, 'expiration_date' => date('Y-m-d', strtotime('+3 months'))],
        ];

        foreach ($coupons as $coupon) {
            $this->db->table('coupons')->insert(array_merge($coupon, [
                'used_count' => 0,
                'applicable_courts' => null,
                'status'     => 'active',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]));
        }
    }
}
