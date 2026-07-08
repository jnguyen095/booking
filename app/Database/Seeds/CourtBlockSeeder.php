<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CourtBlockSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('court_blocks')->countAllResults() > 0) {
            return;
        }

        $courts = $this->db->table('courts')->get()->getResultArray();
        if ($courts === []) {
            return;
        }

        $this->db->table('court_blocks')->insert([
            'court_id'    => $courts[0]['id'],
            'booking_date' => date('Y-m-d', strtotime('+3 days')),
            'start_time'  => '08:00:00',
            'end_time'    => '10:00:00',
            'reason_type' => 'cleaning',
            'reason'      => 'Deep cleaning and net inspection.',
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        $this->db->table('court_blocks')->insert([
            'court_id'    => end($courts)['id'],
            'booking_date' => date('Y-m-d', strtotime('+5 days')),
            'start_time'  => '18:00:00',
            'end_time'    => '22:00:00',
            'reason_type' => 'tournament',
            'reason'      => 'Regional pickleball tournament finals.',
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
    }
}
