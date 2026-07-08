<?php

namespace App\Services;

use App\Repositories\BookingLockRepository;
use App\Repositories\BookingRepository;
use App\Repositories\CourtBlockRepository;
use App\Repositories\CourtRepository;

/**
 * Module 6 - Court Availability. Builds the AJAX-friendly availability grid
 * (green = available, red = booked, gray = maintenance, orange = pending/locked,
 * muted = past) for one or all courts on a given date.
 */
class AvailabilityService
{
    protected CourtRepository $courts;
    protected BookingRepository $bookings;
    protected CourtBlockRepository $blocks;
    protected BookingLockRepository $locks;
    protected SettingService $settings;
    protected PricingService $pricing;

    public function __construct()
    {
        $this->courts   = new CourtRepository();
        $this->bookings = new BookingRepository();
        $this->blocks   = new CourtBlockRepository();
        $this->locks    = new BookingLockRepository();
        $this->settings = new SettingService();
        $this->pricing  = new PricingService();
    }

    public function getAvailability(string $date, ?int $courtId = null): array
    {
        $courts = $courtId !== null
            ? array_filter([$this->courts->find($courtId)])
            : $this->courts->all(true);

        $slotTemplate = $this->buildSlotTemplate();

        $result = [];
        foreach ($courts as $court) {
            $result[] = [
                'court_id'   => (int) $court['id'],
                'court_name' => $court['name'],
                'court_status' => $court['status'],
                'slots'      => $this->buildSlotsForCourt($court, $date, $slotTemplate),
            ];
        }

        return $result;
    }

    protected function buildSlotTemplate(): array
    {
        $opening  = $this->settings->get('opening_time', '06:00');
        $closing  = $this->settings->get('closing_time', '22:00');
        $interval = $this->settings->getInt('booking_interval_minutes') ?: 30;

        $slots = [];
        $cursor = strtotime($opening);
        $end    = strtotime($closing);

        while ($cursor < $end) {
            $slotEnd = $cursor + ($interval * 60);
            if ($slotEnd > $end) {
                break;
            }
            $slots[] = [date('H:i:s', $cursor), date('H:i:s', $slotEnd)];
            $cursor = $slotEnd;
        }

        return $slots;
    }

    protected function buildSlotsForCourt(array $court, string $date, array $slotTemplate): array
    {
        $courtId = (int) $court['id'];

        if ($court['status'] !== 'active') {
            return array_map(static fn ($slot) => [
                'start_time' => substr($slot[0], 0, 5),
                'end_time'   => substr($slot[1], 0, 5),
                'status'     => 'maintenance',
                'price'      => null,
            ], $slotTemplate);
        }

        $bookings = $this->bookings->forCourtAndDate($courtId, $date);
        $blocks   = $this->blocks->forCourtAndDateRange($courtId, $date, $date);
        $locks    = $this->locks->activeForCourtAndDate($courtId, $date);

        $today   = date('Y-m-d');
        $now     = date('H:i:s');
        $isToday = $date === $today;
        $isPastDate = $date < $today;

        $slots = [];
        foreach ($slotTemplate as [$start, $end]) {
            $status = 'available';

            foreach ($blocks as $block) {
                if ($block['start_time'] < $end && $block['end_time'] > $start) {
                    $status = 'maintenance';
                    break;
                }
            }

            if ($status === 'available') {
                foreach ($bookings as $booking) {
                    if ($booking['start_time'] < $end && $booking['end_time'] > $start) {
                        $status = 'booked';
                        break;
                    }
                }
            }

            if ($status === 'available') {
                foreach ($locks as $lock) {
                    if ($lock['start_time'] < $end && $lock['end_time'] > $start) {
                        $status = 'pending';
                        break;
                    }
                }
            }

            // A slot that has already started/passed can never be booked
            // (Business Rule: booking time cannot be in the past), so it's
            // marked disabled regardless of what would otherwise be its status.
            if ($isPastDate || ($isToday && $start <= $now)) {
                $status = 'past';
            }

            $price = in_array($status, ['maintenance', 'past'], true) ? null : $this->pricing->calculate($courtId, $date, $start, $end)['average_price_per_hour'];

            $slots[] = [
                'start_time' => substr($start, 0, 5),
                'end_time'   => substr($end, 0, 5),
                'status'     => $status,
                'price'      => $price,
            ];
        }

        return $slots;
    }
}
