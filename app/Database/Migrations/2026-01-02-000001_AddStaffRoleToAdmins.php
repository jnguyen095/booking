<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds the 'staff' role to admins.role. Staff have a restricted Admin
 * Portal view (Dashboard, Bookings, Calendar, Recurring Bookings, Court
 * Blocking, Customers only) - see AdminAuthFilter role checks in Routes.php.
 */
class AddStaffRoleToAdmins extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('admins', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['super_admin', 'manager', 'staff'],
                'default'    => 'staff',
            ],
        ]);
    }

    public function down(): void
    {
        $this->db->query("UPDATE admins SET role = 'manager' WHERE role = 'staff'");

        $this->forge->modifyColumn('admins', [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['super_admin', 'manager'],
                'default'    => 'manager',
            ],
        ]);
    }
}
