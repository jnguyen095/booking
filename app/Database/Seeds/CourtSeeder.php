<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CourtSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('courts')->countAllResults() > 0) {
            return;
        }

        $courts = [
            [
                'name' => 'Center Court', 'court_number' => 'C1', 'type' => 'outdoor', 'status' => 'active',
                'capacity' => 4, 'amenities' => ['parking', 'toilet', 'drinking_water'],
                'description' => 'Our flagship outdoor court with premium acrylic surface and stadium-style seating.',
                'display_order' => 1,
            ],
            [
                'name' => 'Court A - Indoor', 'court_number' => 'A1', 'type' => 'indoor', 'status' => 'active',
                'capacity' => 4, 'amenities' => ['parking', 'toilet', 'shower', 'air_conditioner', 'locker'],
                'description' => 'Fully air-conditioned indoor court, perfect for competitive play in any weather.',
                'display_order' => 2,
            ],
            [
                'name' => 'Court B - Indoor', 'court_number' => 'A2', 'type' => 'indoor', 'status' => 'active',
                'capacity' => 4, 'amenities' => ['parking', 'toilet', 'shower', 'air_conditioner', 'locker'],
                'description' => 'Sister court to Court A, ideal for tournaments and clinics.',
                'display_order' => 3,
            ],
            [
                'name' => 'Garden Court', 'court_number' => 'G1', 'type' => 'outdoor', 'status' => 'active',
                'capacity' => 4, 'amenities' => ['drinking_water', 'toilet'],
                'description' => 'A quieter outdoor court surrounded by greenery - great for casual games.',
                'display_order' => 4,
            ],
            [
                'name' => 'Court C - Maintenance', 'court_number' => 'C2', 'type' => 'outdoor', 'status' => 'maintenance',
                'capacity' => 4, 'amenities' => ['parking'],
                'description' => 'Currently resurfacing - back online soon.',
                'display_order' => 5,
            ],
        ];

        foreach ($courts as $court) {
            $court['amenities']  = json_encode($court['amenities']);
            $court['created_at'] = date('Y-m-d H:i:s');
            $court['updated_at'] = date('Y-m-d H:i:s');
            $this->db->table('courts')->insert($court);
        }
    }
}
