<?php

namespace Tests\Support;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use Tests\Support\Database\Seeds\TestSeeder;

/**
 * Shared base for tests that need a real (transactional) database -
 * migrations run once against the `tests` DB group, each test runs inside
 * a transaction that's rolled back afterwards, and minimal fixtures
 * (settings/courts/pricing) are seeded via TestSeeder.
 */
abstract class FeatureTestCase extends CIUnitTestCase
{
    use DatabaseTestTrait;

    protected $namespace = 'App';
    protected $refresh   = true;
    protected $seed      = TestSeeder::class;
}
