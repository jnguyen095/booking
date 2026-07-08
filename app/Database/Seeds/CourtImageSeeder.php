<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Seeds a lightweight placeholder photo for each court so the frontend
 * gallery/listing isn't empty out of the box. Real photos should be
 * uploaded via Admin > Courts > Manage Images (Module 3).
 */
class CourtImageSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('court_images')->countAllResults() > 0) {
            return;
        }

        $uploadDir = FCPATH . 'assets/uploads/courts/';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // A tiny 640x360 solid-color placeholder JPEG, encoded inline so the
        // seeder has no external asset dependency.
        $placeholderBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=';
        $binary = base64_decode($placeholderBase64);

        $courts = $this->db->table('courts')->get()->getResultArray();

        foreach ($courts as $court) {
            $filename = 'seed_placeholder_' . $court['id'] . '.png';
            file_put_contents($uploadDir . $filename, $binary);

            $this->db->table('court_images')->insert([
                'court_id'   => $court['id'],
                'image_path' => 'assets/uploads/courts/' . $filename,
                'is_primary' => 1,
                'sort_order' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
