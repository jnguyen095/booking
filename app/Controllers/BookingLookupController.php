<?php

namespace App\Controllers;

use App\Services\SettingService;

/**
 * Module 12 - Booking Lookup, Module 13 - Booking Cancellation.
 * The page itself is a thin shell; search/cancel happen via AJAX against
 * the /api/booking/search and /api/booking/cancel endpoints.
 */
class BookingLookupController extends BaseController
{
    public function index()
    {
        $settings = new SettingService();

        return view('frontend/booking_lookup/index', [
            'title'          => 'Đặt Sân Của Tôi',
            'cutoffHours'    => $settings->getInt('cancellation_cutoff_hours'),
        ]);
    }
}
