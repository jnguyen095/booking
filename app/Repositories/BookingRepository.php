<?php

namespace App\Repositories;

use App\Models\BookingModel;
use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;

/**
 * Data-access layer for bookings. The overlap-detection methods here are the
 * backbone of Module 9 (Concurrency Protection) - they must always be called
 * from within an open database transaction so that the FOR UPDATE row locks
 * are held until the booking is either committed or rolled back.
 */
class BookingRepository
{
    protected BookingModel $model;
    protected ConnectionInterface|BaseConnection $db;

    public function __construct()
    {
        $this->model = new BookingModel();
        $this->db    = db_connect();
    }

    public function find(int $id): ?array
    {
        return $this->model->find($id) ?: null;
    }

    public function findWithDetails(int $id): ?array
    {
        $row = $this->model
            ->select('bookings.*, customers.name as customer_name, customers.phone as customer_phone, customers.email as customer_email, courts.name as court_name, courts.court_number')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->join('courts', 'courts.id = bookings.court_id')
            ->where('bookings.id', $id)
            ->first();

        return $row ?: null;
    }

    public function findByBookingNo(string $bookingNo): ?array
    {
        return $this->model->findByBookingNo($bookingNo);
    }

    /**
     * Locks and returns any active bookings overlapping the given slot.
     * MUST be called inside a transaction (see BookingService::createBooking).
     */
    public function findOverlappingForUpdate(int $courtId, string $date, string $startTime, string $endTime, ?int $excludeId = null): array
    {
        $sql = 'SELECT * FROM bookings
                WHERE court_id = ?
                  AND booking_date = ?
                  AND status IN (\'pending\', \'confirmed\', \'checked_in\')
                  AND start_time < ?
                  AND end_time > ?';
        $params = [$courtId, $date, $endTime, $startTime];

        if ($excludeId !== null) {
            $sql .= ' AND id != ?';
            $params[] = $excludeId;
        }

        $sql .= ' FOR UPDATE';

        return $this->db->query($sql, $params)->getResultArray();
    }

    public function create(array $data): int|false
    {
        return $this->model->insert($data, true);
    }

    public function update(int $id, array $data): bool
    {
        return $this->model->update($id, $data);
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        $builder = $this->model
            ->select('bookings.*, customers.name as customer_name, customers.phone as customer_phone, courts.name as court_name')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->join('courts', 'courts.id = bookings.court_id')
            ->orderBy('bookings.booking_date', 'DESC')
            ->orderBy('bookings.start_time', 'DESC');

        if (! empty($filters['status'])) {
            $builder->where('bookings.status', $filters['status']);
        }
        if (! empty($filters['court_id'])) {
            $builder->where('bookings.court_id', $filters['court_id']);
        }
        if (! empty($filters['date_from'])) {
            $builder->where('bookings.booking_date >=', $filters['date_from']);
        }
        if (! empty($filters['date_to'])) {
            $builder->where('bookings.booking_date <=', $filters['date_to']);
        }
        if (! empty($filters['search'])) {
            $builder->groupStart()
                ->like('bookings.booking_no', $filters['search'])
                ->orLike('customers.name', $filters['search'])
                ->orLike('customers.phone', $filters['search'])
                ->groupEnd();
        }

        $data = $builder->paginate($perPage);

        return ['data' => $data, 'pager' => $this->model->pager];
    }

    public function forCalendar(string $start, string $end, ?int $courtId = null): array
    {
        $builder = $this->model
            ->select('bookings.*, customers.name as customer_name, customers.phone as customer_phone, courts.name as court_name')
            ->join('customers', 'customers.id = bookings.customer_id')
            ->join('courts', 'courts.id = bookings.court_id')
            ->where('bookings.booking_date >=', $start)
            ->where('bookings.booking_date <=', $end)
            ->where('bookings.status !=', 'cancelled');

        if ($courtId !== null) {
            $builder->where('bookings.court_id', $courtId);
        }

        return $builder->findAll();
    }

    /**
     * Read-only listing of active bookings for a court on a given date, used
     * to render the availability grid (Module 6). Not locked - purely informational.
     */
    public function forCourtAndDate(int $courtId, string $date): array
    {
        return $this->model
            ->where('court_id', $courtId)
            ->where('booking_date', $date)
            ->whereIn('status', BookingModel::ACTIVE_STATUSES)
            ->findAll();
    }

    public function forCustomer(int $customerId): array
    {
        return $this->model
            ->select('bookings.*, courts.name as court_name')
            ->join('courts', 'courts.id = bookings.court_id')
            ->where('customer_id', $customerId)
            ->orderBy('booking_date', 'DESC')
            ->orderBy('start_time', 'DESC')
            ->findAll();
    }

    public function customerTotalSpending(int $customerId): float
    {
        $row = $this->model
            ->selectSum('total')
            ->where('customer_id', $customerId)
            ->where('status', 'completed')
            ->first();

        return (float) ($row['total'] ?? 0);
    }

    public function expirePendingBookings(int $olderThanMinutes = 15): int
    {
        $threshold = date('Y-m-d H:i:s', strtotime("-{$olderThanMinutes} minutes"));

        $this->model->where('status', 'pending')
            ->where('created_at <', $threshold)
            ->set(['status' => 'expired'])
            ->update();

        return $this->db->affectedRows();
    }

    public function errors(): array
    {
        return $this->model->errors();
    }
}
