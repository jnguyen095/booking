<?php

namespace Tests\Unit;

use App\Services\RecurringBookingService;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * Module 8 - Recurring Booking occurrence generation.
 */
final class RecurringBookingServiceTest extends CIUnitTestCase
{
    private RecurringBookingService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RecurringBookingService();
    }

    public function testWeeklyGeneratesExpectedThursdays(): void
    {
        // SRS Module 8 example: every Thursday, until 31 July.
        $dates = $this->service->generateOccurrenceDates('weekly', '2026-07-01', '2026-07-31', 4);

        $this->assertSame(['2026-07-02', '2026-07-09', '2026-07-16', '2026-07-23', '2026-07-30'], $dates);
    }

    public function testDailyGeneratesEveryDateInRange(): void
    {
        $dates = $this->service->generateOccurrenceDates('daily', '2026-07-01', '2026-07-05');

        $this->assertSame(['2026-07-01', '2026-07-02', '2026-07-03', '2026-07-04', '2026-07-05'], $dates);
    }

    public function testMonthlyGeneratesSameDayOfMonth(): void
    {
        $dates = $this->service->generateOccurrenceDates('monthly', '2026-01-15', '2026-04-15');

        $this->assertSame(['2026-01-15', '2026-02-15', '2026-03-15', '2026-04-15'], $dates);
    }

    public function testMonthlyClampsToShorterMonths(): void
    {
        // 31st doesn't exist in February/April - should clamp to the last day of those months.
        $dates = $this->service->generateOccurrenceDates('monthly', '2026-01-31', '2026-04-30');

        $this->assertSame(['2026-01-31', '2026-02-28', '2026-03-31', '2026-04-30'], $dates);
    }

    public function testEndDateBeforeStartDateReturnsEmpty(): void
    {
        $dates = $this->service->generateOccurrenceDates('daily', '2026-07-10', '2026-07-01');

        $this->assertSame([], $dates);
    }
}
