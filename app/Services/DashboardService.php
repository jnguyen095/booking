<?php

namespace App\Services;

use App\Repositories\DashboardRepository;

/**
 * Module 2 - Dashboard.
 */
class DashboardService
{
    protected DashboardRepository $repository;

    public function __construct()
    {
        $this->repository = new DashboardRepository();
    }

    public function getSummary(): array
    {
        return [
            'today_bookings'    => $this->repository->todaysBookingCount(),
            'today_revenue'     => $this->repository->todaysRevenue(),
            'monthly_revenue'   => $this->repository->monthlyRevenue(),
            'total_bookings'    => $this->repository->totalBookings(),
            'total_courts'      => $this->repository->totalCourts(),
            'available_courts'  => $this->repository->availableCourtsCount(),
            'occupied_courts'   => $this->repository->occupiedCourtsNowCount(),
            'upcoming_bookings' => $this->repository->upcomingBookings(10),
            'popular_courts'    => $this->repository->popularCourts(5),
            'peak_hours'        => $this->repository->peakHours(),
        ];
    }

    public function getCharts(): array
    {
        return [
            'daily_revenue'    => $this->repository->dailyRevenueSeries(14),
            'monthly_revenue'  => $this->repository->monthlyRevenueSeries(12),
            'court_utilization' => $this->repository->courtUtilization(),
            'booking_trend'    => $this->repository->bookingTrend(30),
        ];
    }
}
