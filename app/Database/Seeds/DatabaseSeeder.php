<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Master seeder. Run with: php spark db:seed DatabaseSeeder
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);
        $this->call(SettingSeeder::class);
        $this->call(CourtSeeder::class);
        $this->call(CourtImageSeeder::class);
        $this->call(PricingRuleSeeder::class);
        $this->call(CustomerSeeder::class);
        $this->call(CouponSeeder::class);
        $this->call(CourtBlockSeeder::class);
        $this->call(BookingSeeder::class);
    }
}
