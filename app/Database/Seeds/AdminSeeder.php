<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            [
                'username'   => 'admin',
                'password'   => password_hash('Admin@12345', PASSWORD_DEFAULT),
                'name'       => 'Super Admin',
                'email'      => 'admin@picklepro.example',
                'role'       => 'super_admin',
                'status'     => 'active',
                'can_override_conflict' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'manager',
                'password'   => password_hash('Manager@12345', PASSWORD_DEFAULT),
                'name'       => 'Front Desk Manager',
                'email'      => 'manager@picklepro.example',
                'role'       => 'manager',
                'status'     => 'active',
                'can_override_conflict' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username'   => 'staff',
                'password'   => password_hash('Staff@12345', PASSWORD_DEFAULT),
                'name'       => 'Court Staff',
                'email'      => 'staff@picklepro.example',
                'role'       => 'staff',
                'status'     => 'active',
                'can_override_conflict' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($admins as $admin) {
            $exists = $this->db->table('admins')->where('username', $admin['username'])->countAllResults();
            if (! $exists) {
                $this->db->table('admins')->insert($admin);
            }
        }
    }
}
