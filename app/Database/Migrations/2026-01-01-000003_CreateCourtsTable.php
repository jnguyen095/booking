<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCourtsTable extends Migration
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
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'court_number' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['indoor', 'outdoor'],
                'default'    => 'outdoor',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'maintenance', 'disabled'],
                'default'    => 'active',
            ],
            'capacity' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'unsigned'   => true,
                'default'    => 4,
            ],
            'amenities' => [
                'type' => 'TEXT',
                'null' => true,
                'comment' => 'JSON array: parking, toilet, shower, air_conditioner, drinking_water, locker',
            ],
            'display_order' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('court_number');
        $this->forge->addKey('status');
        $this->forge->createTable('courts');
    }

    public function down(): void
    {
        $this->forge->dropTable('courts', true);
    }
}
