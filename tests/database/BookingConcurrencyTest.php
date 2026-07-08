<?php

namespace Tests\Database;

use App\Repositories\CustomerRepository;
use App\Services\BookingService;
use App\Services\CourtBlockService;
use Tests\Support\FeatureTestCase;

/**
 * Module 9 - Concurrency Protection is the most critical part of the SRS
 * (Business Rule #14: never allow double booking). These tests exercise
 * BookingService sequentially to prove the overlap/lock guards reject
 * conflicting requests, since PHPUnit cannot easily fire truly simultaneous
 * HTTP requests; the guarantee itself comes from SELECT ... FOR UPDATE row
 * locks inside a DB transaction, which serializes concurrent requests at
 * the database level regardless of how many app workers call this code.
 */
final class BookingConcurrencyTest extends FeatureTestCase
{
    private BookingService $bookings;
    private int $courtId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->bookings = new BookingService();
        $this->courtId  = (int) $this->db->table('courts')->where('status', 'active')->get()->getRow()->id;
    }

    private function tomorrowAt(string $time): array
    {
        return [(new \DateTimeImmutable('tomorrow'))->format('Y-m-d'), $time];
    }

    public function testSecondOverlappingBookingIsRejected(): void
    {
        [$date, ] = $this->tomorrowAt('19:00');

        $first = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '19:00', 'end_time' => '20:00',
            'name' => 'Alice', 'phone' => '0900000001', 'source' => 'guest',
        ]);
        $this->assertTrue($first['success'], $first['message']);

        // Exact same slot.
        $second = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '19:00', 'end_time' => '20:00',
            'name' => 'Bob', 'phone' => '0900000002', 'source' => 'guest',
        ]);
        $this->assertFalse($second['success']);

        // Partially overlapping slot (19:30-20:30) must also be rejected.
        $third = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '19:30', 'end_time' => '20:30',
            'name' => 'Carol', 'phone' => '0900000003', 'source' => 'guest',
        ]);
        $this->assertFalse($third['success']);

        $this->seeInDatabase('bookings', ['court_id' => $this->courtId, 'booking_date' => $date, 'status' => 'confirmed']);
        $this->assertEquals(1, $this->db->table('bookings')
            ->where('court_id', $this->courtId)->where('booking_date', $date)
            ->where('status', 'confirmed')->countAllResults());
    }

    public function testAdjacentNonOverlappingSlotsAreBothAllowed(): void
    {
        [$date, ] = $this->tomorrowAt('19:00');

        $first = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '19:00', 'end_time' => '20:00',
            'name' => 'Alice', 'phone' => '0900000004', 'source' => 'guest',
        ]);
        $second = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '20:00', 'end_time' => '21:00',
            'name' => 'Bob', 'phone' => '0900000005', 'source' => 'guest',
        ]);

        $this->assertTrue($first['success']);
        $this->assertTrue($second['success']);
    }

    public function testCancelledBookingFreesTheSlot(): void
    {
        [$date, ] = $this->tomorrowAt('10:00');

        $first = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '10:00', 'end_time' => '11:00',
            'name' => 'Alice', 'phone' => '0900000006', 'source' => 'guest',
        ]);
        $this->assertTrue($first['success']);

        $cancel = $this->bookings->cancelBooking((int) $first['booking']['id']);
        $this->assertTrue($cancel['success']);

        $second = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '10:00', 'end_time' => '11:00',
            'name' => 'Bob', 'phone' => '0900000007', 'source' => 'guest',
        ]);
        $this->assertTrue($second['success']);
    }

    public function testBookingNumberIsUniqueAndFollowsExpectedFormat(): void
    {
        [$date, ] = $this->tomorrowAt('06:00');

        $result = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '06:00', 'end_time' => '07:00',
            'name' => 'Dave', 'phone' => '0900000008', 'source' => 'guest',
        ]);

        $this->assertTrue($result['success']);
        $expectedPrefix = 'PB' . str_replace('-', '', $date) . '-';
        $this->assertStringStartsWith($expectedPrefix, $result['booking']['booking_no']);
        $this->assertMatchesRegularExpression('/^PB\d{8}-\d{5}$/', $result['booking']['booking_no']);
    }

    public function testDuplicatePhoneReusesSameCustomerRecord(): void
    {
        $repo = new CustomerRepository();
        $a = $repo->findOrCreateByPhone('0911111111', 'First Name');
        $b = $repo->findOrCreateByPhone('0911111111', 'Updated Name');

        $this->assertSame($a['id'], $b['id']);
        $this->assertSame('Updated Name', $b['name']);
        $this->assertEquals(1, $this->db->table('customers')->where('phone', '0911111111')->countAllResults());
    }

    public function testBookingInThePastIsRejected(): void
    {
        $yesterday = (new \DateTimeImmutable('yesterday'))->format('Y-m-d');

        $result = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $yesterday,
            'start_time' => '10:00', 'end_time' => '11:00',
            'name' => 'Eve', 'phone' => '0900000009', 'source' => 'guest',
        ]);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('quá khứ', strtolower($result['message']));
    }

    public function testEndTimeMustBeAfterStartTime(): void
    {
        [$date, ] = $this->tomorrowAt('10:00');

        $result = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '11:00', 'end_time' => '10:00',
            'name' => 'Eve', 'phone' => '0900000010', 'source' => 'guest',
        ]);

        $this->assertFalse($result['success']);
    }

    public function testBlockedCourtCannotBeBooked(): void
    {
        [$date, ] = $this->tomorrowAt('14:00');

        (new CourtBlockService())->createBlock([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '14:00', 'end_time' => '16:00', 'reason_type' => 'maintenance',
        ]);

        $result = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '14:30', 'end_time' => '15:30',
            'name' => 'Frank', 'phone' => '0900000011', 'source' => 'guest',
        ]);

        $this->assertFalse($result['success']);
    }

    public function testManagerCanOverrideConflictWhenAllowed(): void
    {
        [$date, ] = $this->tomorrowAt('12:00');

        $first = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '12:00', 'end_time' => '13:00',
            'name' => 'Alice', 'phone' => '0900000012', 'source' => 'admin',
        ]);
        $this->assertTrue($first['success']);

        // Without override, rejected.
        $withoutOverride = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '12:00', 'end_time' => '13:00',
            'name' => 'Bob', 'phone' => '0900000013', 'source' => 'admin',
        ], false);
        $this->assertFalse($withoutOverride['success']);

        // With override, allowed and flagged.
        $withOverride = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $date,
            'start_time' => '12:00', 'end_time' => '13:00',
            'name' => 'Carol', 'phone' => '0900000014', 'source' => 'admin',
        ], true);
        $this->assertTrue($withOverride['success']);
        $this->assertEquals(1, $withOverride['booking']['conflict_overridden']);
    }

    public function testGuestCancellationRespectsCutoffWindow(): void
    {
        // Booking starting in 30 minutes - inside the default 2-hour cutoff.
        $soon = (new \DateTimeImmutable('+30 minutes'));

        $result = $this->bookings->createBooking([
            'court_id' => $this->courtId, 'booking_date' => $soon->format('Y-m-d'),
            'start_time' => $soon->format('H:i'), 'end_time' => $soon->modify('+1 hour')->format('H:i'),
            'name' => 'Grace', 'phone' => '0900000015', 'source' => 'guest',
        ]);

        if (! $result['success']) {
            $this->markTestSkipped('Could not seed a near-term booking at the current test run time: ' . $result['message']);
        }

        $cancel = $this->bookings->cancelBookingAsGuest($result['booking']['booking_no'], '0900000015');

        $this->assertFalse($cancel['success']);
        $this->assertStringContainsString('giờ', strtolower($cancel['message']));
    }
}
