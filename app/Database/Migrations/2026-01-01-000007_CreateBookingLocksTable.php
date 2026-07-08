<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateBookingLocksTable extends Migration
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
            'lock_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'comment'    => 'Opaque token returned to the client holding the lock',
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
            'locked_by_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'expires_at' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('lock_token');
        $this->forge->addKey(['court_id', 'booking_date', 'expires_at']);
        $this->forge->addForeignKey('court_id', 'courts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('booking_locks');
    }

    public function down(): void
    {
        $this->forge->dropTable('booking_locks', true);
    }
}
