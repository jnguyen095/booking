<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRecurringBookingsTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'customer_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'court_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'frequency' => [
                'type'       => 'ENUM',
                'constraint' => ['daily', 'weekly', 'monthly'],
                'default'    => 'weekly',
            ],
            'day_of_week' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'null'       => true,
                'comment'    => '0 (Sunday) - 6 (Saturday), used for weekly frequency',
            ],
            'start_date' => [
                'type' => 'DATE',
            ],
            'end_date' => [
                'type' => 'DATE',
            ],
            'start_time' => [
                'type' => 'TIME',
            ],
            'end_time' => [
                'type' => 'TIME',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'cancelled', 'completed'],
                'default'    => 'active',
            ],
            'created_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('customer_id');
        $this->forge->addKey('court_id');
        $this->forge->addForeignKey('customer_id', 'customers', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('court_id', 'courts', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('created_by', 'admins', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('recurring_bookings');
    }

    public function down(): void
    {
        $this->forge->dropTable('recurring_bookings', true);
    }
}
