<?php

namespace Tests\Unit;

use App\Services\PricingService;
use Tests\Support\FeatureTestCase;

/**
 * Covers Module 4 (Pricing Management) - server-side price calculation
 * (Business Rule #9), including the SRS example of a booking that spans
 * a weekday off-peak/peak boundary.
 */
final class PricingServiceTest extends FeatureTestCase
{
    private PricingService $pricing;
    private int $courtId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pricing = new PricingService();
        $this->courtId = (int) $this->db->table('courts')->get()->getRow()->id;
    }

    public function testFlatWeekdayOffPeakRate(): void
    {
        // A Monday within the off-peak weekday window (06:00-17:00 @ 150,000/hr).
        $monday = $this->nextWeekday(1);

        $result = $this->pricing->calculate($this->courtId, $monday, '08:00', '09:00');

        $this->assertSame(150000.0, $result['subtotal']);
        $this->assertSame(1.0, $result['duration_hours']);
    }

    public function testBoundaryCrossingSplitsIntoSegments(): void
    {
        // 16:30-18:00 crosses the 17:00 peak-hour boundary (SRS Module 4 example):
        // 0.5h @ 150,000/hr + 1h @ 250,000/hr = 325,000.
        $monday = $this->nextWeekday(1);

        $result = $this->pricing->calculate($this->courtId, $monday, '16:30', '18:00');

        $this->assertSame(325000.0, $result['subtotal']);
        $this->assertCount(2, $result['breakdown']);
        $this->assertSame(75000.0, $result['breakdown'][0]['amount']);
        $this->assertSame(250000.0, $result['breakdown'][1]['amount']);
    }

    public function testWeekendRateAppliesOnSaturday(): void
    {
        $saturday = $this->nextWeekday(6);

        $result = $this->pricing->calculate($this->courtId, $saturday, '10:00', '11:00');

        $this->assertSame(300000.0, $result['subtotal']);
    }

    /**
     * Returns the next date (Y-m-d) matching the given ISO day-of-week (1=Mon...7=Sun).
     */
    private function nextWeekday(int $isoDayOfWeek): string
    {
        $date = new \DateTimeImmutable('tomorrow');
        while ((int) $date->format('N') !== $isoDayOfWeek) {
            $date = $date->modify('+1 day');
        }

        return $date->format('Y-m-d');
    }
}
