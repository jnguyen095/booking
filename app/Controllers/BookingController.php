<?php

namespace App\Controllers;

use App\Services\BookingService;
use App\Services\CourtService;
use App\Services\SettingService;

/**
 * Module 5 - Guest Booking Flow, Module 6 - Court Availability (frontend pages).
 * The actual availability/hold/confirm logic runs through the AJAX-friendly
 * REST API (Api\AvailabilityController, Api\BookingController) so the page
 * never needs a full reload while booking.
 */
class BookingController extends BaseController
{
    protected CourtService $courts;
    protected SettingService $settings;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
        $this->courts   = new CourtService();
        $this->settings = new SettingService();
    }

    public function index()
    {
        return view('frontend/booking/create', [
            'title'          => 'Đặt Sân',
            'courts'         => $this->courts->all(true),
            'selectedCourt'  => null,
            'advanceDays'    => $this->settings->getInt('advance_booking_days') ?: 30,
        ]);
    }

    public function forCourt(int $id)
    {
        $court = $this->courts->find($id);
        if (! $court || $court['status'] !== 'active') {
            return redirect()->to('booking')->with('error', 'Sân này hiện không khả dụng để đặt.');
        }

        return view('frontend/booking/create', [
            'title'         => 'Đặt Sân',
            'courts'        => $this->courts->all(true),
            'selectedCourt' => $court,
            'advanceDays'   => $this->settings->getInt('advance_booking_days') ?: 30,
        ]);
    }

    public function success(string $bookingNo)
    {
        $bookings = new BookingService();
        $phone    = $this->request->getGet('phone');
        $booking  = $phone ? $bookings->findByBookingNoAndPhone($bookingNo, $phone) : null;

        return view('frontend/booking/success', [
            'title'      => 'Đã Xác Nhận Đặt Sân',
            'bookingNo'  => $bookingNo,
            'booking'    => $booking,
        ]);
    }
}
