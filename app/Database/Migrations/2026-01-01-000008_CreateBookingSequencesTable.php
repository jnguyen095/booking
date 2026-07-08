<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Holds a per-day atomic counter used to generate sequential, gap-free
 * booking numbers (e.g. PB20260703-00001) safely under concurrent requests.
 */
class CreateBookingSequencesTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'booking_date' => [
                'type'       => 'DATE',
            ],
            'last_number' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 0,
            ],
        ]);

        $this->forge->addKey('booking_date', true);
        $this->forge->createTable('booking_sequences');
    }

    public function down(): void
    {
        $this->forge->dropTable('booking_sequences', true);
    }
}
