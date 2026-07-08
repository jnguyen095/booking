<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */

// ---------------------------------------------------------------------
// Frontend (guest) routes
// ---------------------------------------------------------------------
$routes->get('/', 'Home::index');
$routes->get('about', 'Home::about');
$routes->get('contact', 'Home::contact');
$routes->post('contact', 'Home::submitContact');

$routes->get('courts', 'CourtController::index');
$routes->get('courts/(:num)', 'CourtController::show/$1');

$routes->get('booking', 'BookingController::index');
$routes->get('booking/court/(:num)', 'BookingController::forCourt/$1');
$routes->get('booking/success/(:segment)', 'BookingController::success/$1');

$routes->get('booking-lookup', 'BookingLookupController::index');

// ---------------------------------------------------------------------
// Admin Portal
// ---------------------------------------------------------------------
$routes->group('admin', static function (RouteCollection $routes) {
    // Guest-only (not logged in)
    $routes->group('', ['filter' => 'guestonly'], static function (RouteCollection $routes) {
        $routes->get('login', 'Admin\AuthController::loginForm');
        $routes->post('login', 'Admin\AuthController::login', ['filter' => 'loginthrottle']);
        $routes->get('forgot-password', 'Admin\AuthController::forgotPasswordForm');
        $routes->post('forgot-password', 'Admin\AuthController::forgotPassword');
        $routes->get('reset-password/(:segment)', 'Admin\AuthController::resetPasswordForm/$1');
        $routes->post('reset-password/(:segment)', 'Admin\AuthController::resetPassword/$1');
    });

    $routes->get('logout', 'Admin\AuthController::logout');

    // Authenticated admin routes - available to every role (super_admin, manager, staff)
    $routes->group('', ['filter' => 'adminauth'], static function (RouteCollection $routes) {
        $routes->get('change-password', 'Admin\AuthController::changePasswordForm');
        $routes->post('change-password', 'Admin\AuthController::changePassword');

        $routes->get('dashboard', 'Admin\DashboardController::index');
        $routes->get('dashboard/charts', 'Admin\DashboardController::charts');

        // Bookings
        $routes->get('bookings', 'Admin\BookingController::index');
        $routes->get('bookings/create', 'Admin\BookingController::create');
        $routes->post('bookings', 'Admin\BookingController::store');
        $routes->get('bookings/(:num)', 'Admin\BookingController::show/$1');
        $routes->get('bookings/(:num)/edit', 'Admin\BookingController::edit/$1');
        $routes->post('bookings/(:num)', 'Admin\BookingController::update/$1');
        $routes->post('bookings/(:num)/cancel', 'Admin\BookingController::cancel/$1');
        $routes->post('bookings/(:num)/check-in', 'Admin\BookingController::checkIn/$1');
        $routes->post('bookings/(:num)/check-out', 'Admin\BookingController::checkOut/$1');
        $routes->get('bookings/availability', 'Admin\BookingController::availability');

        // Calendar
        $routes->get('calendar', 'Admin\CalendarController::index');
        $routes->get('calendar/events', 'Admin\CalendarController::events');

        // Recurring bookings
        $routes->get('recurring-bookings', 'Admin\RecurringBookingController::index');
        $routes->get('recurring-bookings/create', 'Admin\RecurringBookingController::create');
        $routes->post('recurring-bookings/preview', 'Admin\RecurringBookingController::preview');
        $routes->post('recurring-bookings', 'Admin\RecurringBookingController::store');
        $routes->post('recurring-bookings/(:num)/cancel', 'Admin\RecurringBookingController::cancel/$1');

        // Court blocking
        $routes->get('court-blocks', 'Admin\CourtBlockController::index');
        $routes->post('court-blocks', 'Admin\CourtBlockController::store');
        $routes->post('court-blocks/(:num)/delete', 'Admin\CourtBlockController::delete/$1');

        // Customers
        $routes->get('customers', 'Admin\CustomerController::index');
        $routes->get('customers/(:num)', 'Admin\CustomerController::show/$1');
        $routes->post('customers/(:num)/notes', 'Admin\CustomerController::updateNotes/$1');
        $routes->post('customers/(:num)/blacklist', 'Admin\CustomerController::blacklist/$1');
    });

    // Manager-level routes - super_admin and manager only (NOT staff)
    $routes->group('', ['filter' => 'adminauth:super_admin,manager'], static function (RouteCollection $routes) {
        // Courts
        $routes->get('courts', 'Admin\CourtController::index');
        $routes->get('courts/create', 'Admin\CourtController::create');
        $routes->post('courts', 'Admin\CourtController::store');
        $routes->get('courts/(:num)/edit', 'Admin\CourtController::edit/$1');
        $routes->post('courts/(:num)', 'Admin\CourtController::update/$1');
        $routes->post('courts/(:num)/delete', 'Admin\CourtController::delete/$1');
        $routes->get('courts/(:num)/images', 'Admin\CourtController::images/$1');
        $routes->post('courts/(:num)/images', 'Admin\CourtController::uploadImages/$1');
        $routes->post('courts/images/(:num)/delete', 'Admin\CourtController::deleteImage/$1');
        $routes->post('courts/images/(:num)/primary', 'Admin\CourtController::setPrimaryImage/$1');

        // Pricing
        $routes->get('pricing', 'Admin\PricingController::index');
        $routes->post('pricing', 'Admin\PricingController::store');
        $routes->get('pricing/(:num)/edit', 'Admin\PricingController::edit/$1');
        $routes->post('pricing/(:num)', 'Admin\PricingController::update/$1');
        $routes->post('pricing/(:num)/delete', 'Admin\PricingController::delete/$1');
        $routes->post('pricing/calculate-preview', 'Admin\PricingController::calculatePreview');

        // Coupons
        $routes->get('coupons', 'Admin\CouponController::index');
        $routes->post('coupons', 'Admin\CouponController::store');
        $routes->get('coupons/(:num)/edit', 'Admin\CouponController::edit/$1');
        $routes->post('coupons/(:num)', 'Admin\CouponController::update/$1');
        $routes->post('coupons/(:num)/delete', 'Admin\CouponController::delete/$1');

        // Reports
        $routes->get('reports', 'Admin\ReportController::index');
        $routes->get('reports/export/csv', 'Admin\ReportController::exportCsv');
        $routes->get('reports/export/pdf', 'Admin\ReportController::exportPdf');

        // Audit log
        $routes->get('audit-logs', 'Admin\AuditLogController::index');

        // Settings
        $routes->get('settings', 'Admin\SettingController::index');
        $routes->post('settings', 'Admin\SettingController::update');
    });

    // Super-admin only routes
    $routes->group('', ['filter' => 'adminauth:super_admin'], static function (RouteCollection $routes) {
        $routes->get('admins', 'Admin\AdminUserController::index');
        $routes->post('admins', 'Admin\AdminUserController::store');
        $routes->post('admins/(:num)', 'Admin\AdminUserController::update/$1');
    });
});

// ---------------------------------------------------------------------
// REST API (Section 6)
// ---------------------------------------------------------------------
$routes->group('api', static function (RouteCollection $routes) {
    $routes->get('courts', 'Api\CourtController::index');
    $routes->get('courts/(:num)', 'Api\CourtController::show/$1');
    $routes->get('availability', 'Api\AvailabilityController::index');

    $routes->post('booking', 'Api\BookingController::create');
    $routes->put('booking/(:num)', 'Api\BookingController::update/$1');
    $routes->delete('booking/(:num)', 'Api\BookingController::delete/$1');
    $routes->get('booking/search', 'Api\BookingController::search');
    $routes->post('booking/hold', 'Api\BookingController::hold');
    $routes->post('booking/release', 'Api\BookingController::release');
    $routes->post('booking/cancel', 'Api\BookingController::cancelByGuest');

    $routes->post('admin/login', 'Api\AdminAuthController::login');
    $routes->get('dashboard', 'Api\DashboardController::index', ['filter' => 'adminauth']);
});
