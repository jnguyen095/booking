<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use Faker\Factory;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('customers')->countAllResults() > 0) {
            return;
        }

        $faker = Factory::create();
        $used  = [];

        for ($i = 0; $i < 20; $i++) {
            do {
                $phone = '09' . $faker->numerify('########');
            } while (isset($used[$phone]));
            $used[$phone] = true;

            $this->db->table('customers')->insert([
                'name'       => $faker->name(),
                'phone'      => $phone,
                'email'      => $faker->boolean(70) ? $faker->safeEmail() : null,
                'notes'      => null,
                'is_blacklisted' => 0,
                'created_at' => date('Y-m-d H:i:s', strtotime('-' . random_int(1, 90) . ' days')),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }
}
