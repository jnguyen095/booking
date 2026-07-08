<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adds foreign keys that reference tables created later in the migration
 * sequence (bookings.coupon_id -> coupons, bookings.recurring_id -> recurring_bookings,
 * bookings.created_by -> admins).
 */
class AddDeferredForeignKeys extends Migration
{
    public function up(): void
    {
        $this->forge->addForeignKey('coupon_id', 'coupons', 'id', 'SET NULL', 'SET NULL', 'bookings_coupon_id_foreign');
        $this->forge->addForeignKey('recurring_id', 'recurring_bookings', 'id', 'SET NULL', 'SET NULL', 'bookings_recurring_id_foreign');
        $this->forge->addForeignKey('created_by', 'admins', 'id', 'SET NULL', 'SET NULL', 'bookings_created_by_foreign');
        $this->forge->processIndexes('bookings');
    }

    public function down(): void
    {
        $this->db->disableForeignKeyChecks();
        $this->forge->dropForeignKey('bookings', 'bookings_coupon_id_foreign');
        $this->forge->dropForeignKey('bookings', 'bookings_recurring_id_foreign');
        $this->forge->dropForeignKey('bookings', 'bookings_created_by_foreign');
        $this->db->enableForeignKeyChecks();
    }
}
