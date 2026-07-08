<?php

namespace App\Repositories;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;

/**
 * Aggregate queries backing the Reports module (Module 14).
 */
class ReportRepository
{
    protected ConnectionInterface|BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    public function revenueBetween(string $from, string $to, string $groupBy = 'day'): array
    {
        $format = match ($groupBy) {
            'week'  => '%x-W%v',
            'month' => '%Y-%m',
            'year'  => '%Y',
            default => '%Y-%m-%d',
        };

        return $this->db->query(
            "SELECT DATE_FORMAT(booking_date, '{$format}') as period, SUM(total) as revenue, COUNT(id) as bookings_count
             FROM bookings
             WHERE booking_date BETWEEN ? AND ? AND status IN ('confirmed', 'checked_in', 'completed')
             GROUP BY period
             ORDER BY period ASC",
            [$from, $to]
        )->getResultArray();
    }

    public function bookingStatistics(string $from, string $to): array
    {
        return $this->db->query(
            "SELECT status, COUNT(id) as total
             FROM bookings
             WHERE booking_date BETWEEN ? AND ?
             GROUP BY status",
            [$from, $to]
        )->getResultArray();
    }

    public function courtUtilization(string $from, string $to): array
    {
        return $this->db->query(
            'SELECT courts.id, courts.name,
                    COUNT(bookings.id) as bookings_count,
                    COALESCE(SUM(bookings.total), 0) as revenue,
                    COALESCE(SUM(bookings.duration), 0) as hours_booked
             FROM courts
             LEFT JOIN bookings ON bookings.court_id = courts.id
                    AND bookings.booking_date BETWEEN ? AND ?
                    AND bookings.status IN ("confirmed", "checked_in", "completed")
             GROUP BY courts.id
             ORDER BY revenue DESC',
            [$from, $to]
        )->getResultArray();
    }

    public function topCustomers(string $from, string $to, int $limit = 10): array
    {
        return $this->db->query(
            'SELECT customers.id, customers.name, customers.phone,
                    COUNT(bookings.id) as bookings_count,
                    COALESCE(SUM(bookings.total), 0) as total_spent
             FROM customers
             JOIN bookings ON bookings.customer_id = customers.id
                    AND bookings.booking_date BETWEEN ? AND ?
                    AND bookings.status IN ("confirmed", "checked_in", "completed")
             GROUP BY customers.id
             ORDER BY total_spent DESC
             LIMIT ?',
            [$from, $to, $limit]
        )->getResultArray();
    }

    public function peakHours(string $from, string $to): array
    {
        return $this->db->query(
            'SELECT HOUR(start_time) as hour, COUNT(id) as total
             FROM bookings
             WHERE booking_date BETWEEN ? AND ? AND status != "cancelled"
             GROUP BY hour
             ORDER BY hour ASC',
            [$from, $to]
        )->getResultArray();
    }

    public function cancellationRate(string $from, string $to): array
    {
        $row = $this->db->query(
            'SELECT
                COUNT(id) as total_bookings,
                SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) as cancelled_count
             FROM bookings
             WHERE booking_date BETWEEN ? AND ?',
            [$from, $to]
        )->getRowArray();

        $total     = (int) ($row['total_bookings'] ?? 0);
        $cancelled = (int) ($row['cancelled_count'] ?? 0);

        return [
            'total_bookings'   => $total,
            'cancelled_count'  => $cancelled,
            'cancellation_rate' => $total > 0 ? round(($cancelled / $total) * 100, 2) : 0.0,
        ];
    }

    /**
     * Full detail rows for the given range, used for CSV/Excel/PDF export.
     */
    public function bookingsForExport(string $from, string $to): array
    {
        return $this->db->table('bookings')
            ->select('bookings.booking_no, customers.name as customer_name, customers.phone as customer_phone, courts.name as court_name, bookings.booking_date, bookings.start_time, bookings.end_time, bookings.duration, bookings.total, bookings.status, bookings.created_at')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->join('courts', 'courts.id = bookings.court_id')
            ->where('bookings.booking_date >=', $from)
            ->where('bookings.booking_date <=', $to)
            ->orderBy('bookings.booking_date', 'ASC')
            ->get()->getResultArray();
    }
}
