<?php

namespace App\Repositories;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;

/**
 * Aggregate queries backing the admin Dashboard (Module 2).
 */
class DashboardRepository
{
    protected ConnectionInterface|BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function todaysBookingCount(): int
    {
        return (int) $this->db->table('bookings')
            ->where('booking_date', date('Y-m-d'))
            ->where('status !=', 'cancelled')
            ->countAllResults();
    }

    public function todaysRevenue(): float
    {
        $row = $this->db->table('bookings')
            ->selectSum('total')
            ->where('booking_date', date('Y-m-d'))
            ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
            ->get()->getRowArray();

        return (float) ($row['total'] ?? 0);
    }

    public function monthlyRevenue(): float
    {
        $row = $this->db->table('bookings')
            ->selectSum('total')
            ->where('DATE_FORMAT(booking_date, "%Y-%m")', date('Y-m'))
            ->whereIn('status', ['confirmed', 'checked_in', 'completed'])
            ->get()->getRowArray();

        return (float) ($row['total'] ?? 0);
    }

    public function totalBookings(): int
    {
        return (int) $this->db->table('bookings')->where('status !=', 'cancelled')->countAllResults();
    }

    public function totalCourts(): int
    {
        return (int) $this->db->table('courts')->countAllResults();
    }

    public function availableCourtsCount(): int
    {
        return (int) $this->db->table('courts')->where('status', 'active')->countAllResults();
    }

    public function occupiedCourtsNowCount(): int
    {
        $now = date('H:i:s');

        return (int) $this->db->table('bookings')
            ->where('booking_date', date('Y-m-d'))
            ->where('start_time <=', $now)
            ->where('end_time >', $now)
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->countAllResults();
    }

    public function upcomingBookings(int $limit = 10): array
    {
        return $this->db->table('bookings')
            ->select('bookings.*, customers.name as customer_name, customers.phone as customer_phone, courts.name as court_name')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->join('courts', 'courts.id = bookings.court_id')
            ->where('bookings.booking_date >=', date('Y-m-d'))
            ->whereIn('bookings.status', ['pending', 'confirmed'])
            ->orderBy('bookings.booking_date', 'ASC')
            ->orderBy('bookings.start_time', 'ASC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    public function popularCourts(int $limit = 5): array
    {
        return $this->db->table('bookings')
            ->select('courts.name, courts.id, COUNT(bookings.id) as total_bookings')
            ->join('courts', 'courts.id = bookings.court_id')
            ->where('bookings.status !=', 'cancelled')
            ->groupBy('courts.id')
            ->orderBy('total_bookings', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }

    public function peakHours(): array
    {
        return $this->db->table('bookings')
            ->select('HOUR(start_time) as hour, COUNT(id) as total')
            ->where('status !=', 'cancelled')
            ->groupBy('hour')
            ->orderBy('total', 'DESC')
            ->get()->getResultArray();
    }

    public function dailyRevenueSeries(int $days = 14): array
    {
        return $this->db->query(
            'SELECT booking_date, SUM(total) as revenue
             FROM bookings
             WHERE booking_date >= ? AND status IN ("confirmed", "checked_in", "completed")
             GROUP BY booking_date
             ORDER BY booking_date ASC',
            [date('Y-m-d', strtotime("-{$days} days"))]
        )->getResultArray();
    }

    public function monthlyRevenueSeries(int $months = 12): array
    {
        return $this->db->query(
            'SELECT DATE_FORMAT(booking_date, "%Y-%m") as month, SUM(total) as revenue
             FROM bookings
             WHERE booking_date >= ? AND status IN ("confirmed", "checked_in", "completed")
             GROUP BY month
             ORDER BY month ASC',
            [date('Y-m-d', strtotime("-{$months} months"))]
        )->getResultArray();
    }

    public function courtUtilization(): array
    {
        return $this->db->query(
            'SELECT courts.name, COUNT(bookings.id) as bookings_count
             FROM courts
             LEFT JOIN bookings ON bookings.court_id = courts.id AND bookings.status != "cancelled"
             GROUP BY courts.id
             ORDER BY bookings_count DESC'
        )->getResultArray();
    }

    public function bookingTrend(int $days = 30): array
    {
        return $this->db->query(
            'SELECT booking_date, COUNT(id) as total
             FROM bookings
             WHERE booking_date >= ? AND status != "cancelled"
             GROUP BY booking_date
             ORDER BY booking_date ASC',
            [date('Y-m-d', strtotime("-{$days} days"))]
        )->getResultArray();
    }
}
