<?php

namespace Tests\Database;

use App\Services\AvailabilityService;
use App\Services\BookingLockService;
use Tests\Support\FeatureTestCase;

/**
 * Past time slots (today's elapsed hours, or any earlier date) must never be
 * selectable by guests or admins/managers - Module 6/9 requirement.
 */
final class PastSlotAvailabilityTest extends FeatureTestCase
{
    private AvailabilityService $availability;
    private BookingLockService $locks;
    private int $courtId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->availability = new AvailabilityService();
        $this->locks        = new BookingLockService();
        $this->courtId      = (int) $this->db->table('courts')->where('status', 'active')->get()->getRow()->id;
    }

    public function testAllSlotsForAPastDateAreMarkedPast(): void
    {
        $yesterday = (new \DateTimeImmutable('yesterday'))->format('Y-m-d');

        $result = $this->availability->getAvailability($yesterday, $this->courtId);
        $slots  = $result[0]['slots'];

        $this->assertNotEmpty($slots);
        foreach ($slots as $slot) {
            $this->assertSame('past', $slot['status'], "Slot {$slot['start_time']} on a past date should be marked 'past'.");
            $this->assertNull($slot['price']);
        }
    }

    public function testFutureDateSlotsAreNotMarkedPast(): void
    {
        $tomorrow = (new \DateTimeImmutable('tomorrow'))->format('Y-m-d');

        $result = $this->availability->getAvailability($tomorrow, $this->courtId);
        $slots  = $result[0]['slots'];

        $pastSlots = array_filter($slots, static fn ($s) => $s['status'] === 'past');
        $this->assertSame([], $pastSlots, 'No slot on a future date should be marked past.');
    }

    public function testHoldingAnAlreadyPassedTimeSlotTodayIsRejected(): void
    {
        $today = date('Y-m-d');

        // 00:00 today is always in the past relative to "now" during a test run.
        $result = $this->locks->hold($this->courtId, $today, '00:00', '01:00', '0900000099');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('đã qua', strtolower($result['message']));
    }

    public function testHoldingAFutureTimeSlotTodaySucceeds(): void
    {
        $today = date('Y-m-d');

        // 23:59 today is (barring a test literally running at midnight) always in the future.
        $result = $this->locks->hold($this->courtId, $today, '23:00', '23:59', '0900000098');

        $this->assertTrue($result['success'], $result['message']);
        $this->locks->release($result['lock_token']);
    }
}
