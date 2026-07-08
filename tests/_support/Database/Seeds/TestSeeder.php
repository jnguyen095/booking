<?php

namespace Tests\Support\Database\Seeds;

use App\Database\Seeds\CourtSeeder;
use App\Database\Seeds\PricingRuleSeeder;
use App\Database\Seeds\SettingSeeder;
use CodeIgniter\Database\Seeder;

/**
 * Minimal fixture set for feature/unit tests: settings, courts and pricing
 * rules, without the heavier customer/booking sample data.
 */
class TestSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(SettingSeeder::class);
        $this->call(CourtSeeder::class);
        $this->call(PricingRuleSeeder::class);
    }
}
