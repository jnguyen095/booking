<?php

namespace App\Database\Seeds;

use App\Services\BookingNumberService;
use App\Services\BookingService;
use App\Services\PricingService;
use CodeIgniter\Database\Seeder;

/**
 * Creates sample bookings across a range of dates. Future/today bookings go
 * through BookingService (the real concurrency-safe, price-calculating
 * path). Historical bookings are inserted directly since BookingService
 * intentionally rejects past dates (Business Rule #1) - here we still reuse
 * PricingService/BookingNumberService so the data looks authentic.
 */
class BookingSeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('bookings')->countAllResults() > 0) {
            return;
        }

        $courts = $this->db->table('courts')->where('status', 'active')->get()->getResultArray();
        if ($courts === []) {
            return;
        }

        $customers = $this->db->table('customers')->get()->getResultArray();
        if ($customers === []) {
            return;
        }

        $service  = new BookingService();
        $pricing  = new PricingService();
        $numbers  = new BookingNumberService();

        $slots   = ['06:00', '07:30', '09:00', '17:00', '18:30', '20:00'];
        $used    = [];
        $created = 0;

        for ($dayOffset = -10; $dayOffset <= 10; $dayOffset++) {
            $date = date('Y-m-d', strtotime("{$dayOffset} days"));
            $bookingsToday = random_int(1, 3);

            for ($i = 0; $i < $bookingsToday; $i++) {
                $court    = $courts[array_rand($courts)];
                $customer = $customers[array_rand($customers)];
                $start    = $slots[array_rand($slots)];
                $end      = date('H:i', strtotime($start . ' +1 hour'));

                $slotKey = $court['id'] . '|' . $date . '|' . $start;
                if (isset($used[$slotKey])) {
                    continue;
                }

                if ($dayOffset > 0 || ($dayOffset === 0 && $start > date('H:i'))) {
                    // Future/today: go through the real booking service.
                    $result = $service->createBooking([
                        'court_id'     => $court['id'],
                        'booking_date' => $date,
                        'start_time'   => $start,
                        'end_time'     => $end,
                        'name'         => $customer['name'],
                        'phone'        => $customer['phone'],
                        'email'        => $customer['email'],
                        'source'       => 'guest',
                        'status'       => 'confirmed',
                    ]);

                    if ($result['success']) {
                        $used[$slotKey] = true;
                        $created++;
                    }

                    continue;
                }

                // Past dates: insert directly with a realistic mix of statuses.
                $priceResult = $pricing->calculate((int) $court['id'], $date, $start . ':00', $end . ':00');
                $bookingNo   = $numbers->generate($date);

                $roll   = random_int(1, 100);
                $status = $roll <= 70 ? 'completed' : ($roll <= 90 ? 'cancelled' : 'no_show_expired');
                $status = $status === 'no_show_expired' ? 'expired' : $status;

                $this->db->table('bookings')->insert([
                    'booking_no'   => $bookingNo,
                    'customer_id'  => $customer['id'],
                    'court_id'     => $court['id'],
                    'booking_date' => $date,
                    'start_time'   => $start . ':00',
                    'end_time'     => $end . ':00',
                    'duration'     => $priceResult['duration_hours'],
                    'price'        => $priceResult['average_price_per_hour'],
                    'subtotal'     => $priceResult['subtotal'],
                    'discount'     => 0,
                    'total'        => $priceResult['subtotal'],
                    'status'       => $status,
                    'source'       => 'guest',
                    'checked_in_at'  => $status === 'completed' ? "{$date} {$start}:00" : null,
                    'checked_out_at' => $status === 'completed' ? "{$date} {$end}:00" : null,
                    'cancelled_at'   => $status === 'cancelled' ? "{$date} 09:00:00" : null,
                    'cancellation_reason' => $status === 'cancelled' ? 'Customer requested cancellation.' : null,
                    'created_at'   => "{$date} 08:00:00",
                    'updated_at'   => "{$date} 08:00:00",
                ]);

                $used[$slotKey] = true;
                $created++;
            }
        }

        echo "  Seeded {$created} sample bookings.\n";
    }
}
