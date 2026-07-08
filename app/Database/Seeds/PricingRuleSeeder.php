<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PricingRuleSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('pricing_rules')->countAllResults() > 0) {
            return;
        }

        $courtIds = array_column($this->db->table('courts')->get()->getResultArray(), 'id');

        foreach ($courtIds as $courtId) {
            $rules = [
                ['name' => 'Weekday Off-Peak', 'day_type' => 'weekday', 'start_time' => '06:00:00', 'end_time' => '17:00:00', 'price' => 150000, 'priority' => 1],
                ['name' => 'Weekday Peak',     'day_type' => 'weekday', 'start_time' => '17:00:00', 'end_time' => '22:00:00', 'price' => 250000, 'priority' => 1],
                ['name' => 'Weekend',          'day_type' => 'weekend', 'start_time' => '06:00:00', 'end_time' => '22:00:00', 'price' => 300000, 'priority' => 1],
            ];

            foreach ($rules as $rule) {
                $this->db->table('pricing_rules')->insert(array_merge($rule, [
                    'court_id'   => $courtId,
                    'status'     => 'active',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]));
            }
        }
    }
}
