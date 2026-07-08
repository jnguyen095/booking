<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCourtBlocksTable extends Migration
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
            'court_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'booking_date' => [
                'type' => 'DATE',
            ],
            'start_time' => [
                'type' => 'TIME',
            ],
            'end_time' => [
                'type' => 'TIME',
            ],
            'reason_type' => [
                'type'       => 'ENUM',
                'constraint' => ['maintenance', 'tournament', 'private_event', 'cleaning', 'other'],
                'default'    => 'maintenance',
            ],
            'reason' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addKey(['court_id', 'booking_date']);
        $this->forge->addForeignKey('court_id', 'courts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('created_by', 'admins', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('court_blocks');
    }

    public function down(): void
    {
        $this->forge->dropTable('court_blocks', true);
    }
}
