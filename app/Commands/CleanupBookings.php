<?php

namespace App\Commands;

use App\Repositories\BookingLockRepository;
use App\Services\BookingService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Housekeeping command for Module 9 - purges expired temporary booking
 * locks and marks stale pending bookings as expired. Intended to be run
 * on a schedule (e.g. every minute via cron / Windows Task Scheduler):
 *
 *   php spark bookings:cleanup
 */
class CleanupBookings extends BaseCommand
{
    protected $group       = 'Booking';
    protected $name        = 'bookings:cleanup';
    protected $description = 'Purges expired booking locks and marks stale pending bookings as expired.';

    public function run(array $params)
    {
        $purged = (new BookingLockRepository())->purgeExpired();
        CLI::write("Purged {$purged} expired booking lock(s).", 'green');

        $expired = (new BookingService())->expireStaleBookings();
        CLI::write("Marked {$expired} stale pending booking(s) as expired.", 'green');
    }
}
