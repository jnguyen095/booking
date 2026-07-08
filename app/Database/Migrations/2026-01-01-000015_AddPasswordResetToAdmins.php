<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPasswordResetToAdmins extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('admins', [
            'reset_token' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => true,
                'after'      => 'password',
            ],
            'reset_token_expires_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'after' => 'reset_token',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('admins', ['reset_token', 'reset_token_expires_at']);
    }
}
