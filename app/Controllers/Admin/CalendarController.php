<?php

namespace App\Controllers\Admin;

use App\Repositories\BookingRepository;
use App\Repositories\CourtBlockRepository;
use App\Services\CourtService;

/**
 * Module 7 - Booking Calendar. FullCalendar-driven Day/Week/Month views.
 * Green = available (empty calendar space), Red = booked, Gray = maintenance,
 * Orange = pending.
 */
class CalendarController extends AdminBaseController
{
    protected BookingRepository $bookings;
    protected CourtBlockRepository $blocks;
    protected CourtService $courts;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->bookings = new BookingRepository();
        $this->blocks   = new CourtBlockRepository();
        $this->courts   = new CourtService();
    }

    public function index()
    {
        return view('admin/calendar/index', [
            'title'  => 'Lịch Đặt Sân',
            'courts' => $this->courts->all(),
        ]);
    }

    public function events()
    {
        $start   = substr((string) $this->request->getGet('start'), 0, 10);
        $end     = substr((string) $this->request->getGet('end'), 0, 10);
        $courtId = $this->request->getGet('court_id') ?: null;

        $events = [];

        foreach ($this->bookings->forCalendar($start, $end, $courtId ? (int) $courtId : null) as $b) {
            $color = match ($b['status']) {
                'pending'   => '#fd7e14',
                'completed' => '#6c757d',
                default     => '#dc3545',
            };

            $events[] = [
                'id'    => 'booking-' . $b['id'],
                'title' => $b['court_name'] . ' - ' . $b['customer_name'],
                'start' => $b['booking_date'] . 'T' . $b['start_time'],
                'end'   => $b['booking_date'] . 'T' . $b['end_time'],
                'color' => $color,
                'extendedProps' => [
                    'type'        => 'booking',
                    'bookingId'   => $b['id'],
                    'bookingNo'   => $b['booking_no'],
                    'status'      => $b['status'],
                    'customer'    => $b['customer_name'],
                    'phone'       => $b['customer_phone'],
                    'total'       => $b['total'],
                ],
            ];
        }

        $courtIds = $courtId ? [(int) $courtId] : array_column($this->courts->all(), 'id');
        foreach ($courtIds as $cid) {
            foreach ($this->blocks->forCourtAndDateRange($cid, $start, $end) as $blk) {
                $events[] = [
                    'id'    => 'block-' . $blk['id'],
                    'title' => 'Bị chặn: ' . reason_type_label($blk['reason_type']),
                    'start' => $blk['booking_date'] . 'T' . $blk['start_time'],
                    'end'   => $blk['booking_date'] . 'T' . $blk['end_time'],
                    'color' => '#6c757d',
                    'extendedProps' => ['type' => 'block'],
                ];
            }
        }

        return $this->response->setJSON($events);
    }
}
