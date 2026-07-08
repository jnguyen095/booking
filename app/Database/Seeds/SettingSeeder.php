<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'opening_time'                     => '06:00',
            'closing_time'                      => '22:00',
            'booking_interval_minutes'          => '30',
            'min_booking_duration_minutes'      => '30',
            'max_booking_duration_minutes'      => '180',
            'advance_booking_days'              => '30',
            'cancellation_cutoff_hours'         => '2',
            'currency'                          => 'VND',
            'currency_symbol'                    => 'đ',
            'company_name'                        => 'PicklePro Courts',
            'company_phone'                        => '(028) 1234 5678',
            'company_email'                          => 'info@picklepro.example',
            'company_address'                          => '123 Sports Avenue, District 1, Ho Chi Minh City',
            'guest_recurring_booking_enabled'    => '0',
            'pending_booking_expiry_minutes'     => '15',
            'default_price_per_hour'             => '150000',
        ];

        foreach ($defaults as $key => $value) {
            $exists = $this->db->table('settings')->where('setting_key', $key)->countAllResults();
            if (! $exists) {
                $this->db->table('settings')->insert([
                    'setting_key'   => $key,
                    'setting_value' => $value,
                    'setting_group' => 'general',
                    'updated_at'    => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
