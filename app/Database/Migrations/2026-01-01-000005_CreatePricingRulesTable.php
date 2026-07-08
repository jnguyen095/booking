<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePricingRulesTable extends Migration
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
                'null'       => true,
                'comment'    => 'NULL means the rule applies to all courts',
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'day_type' => [
                'type'       => 'ENUM',
                'constraint' => ['weekday', 'weekend', 'holiday', 'custom_date'],
                'default'    => 'weekday',
            ],
            'custom_date' => [
                'type' => 'DATE',
                'null' => true,
                'comment' => 'Used when day_type = custom_date',
            ],
            'start_time' => [
                'type' => 'TIME',
            ],
            'end_time' => [
                'type' => 'TIME',
            ],
            'price' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'priority' => [
                'type'       => 'SMALLINT',
                'constraint' => 5,
                'default'    => 0,
                'comment'    => 'Higher priority rules win when multiple rules overlap',
            ],
            'effective_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'expiration_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['active', 'inactive'],
                'default'    => 'active',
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
        $this->forge->addKey('court_id');
        $this->forge->addKey(['day_type', 'status']);
        $this->forge->addForeignKey('court_id', 'courts', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pricing_rules');
    }

    public function down(): void
    {
        $this->forge->dropTable('pricing_rules', true);
    }
}
