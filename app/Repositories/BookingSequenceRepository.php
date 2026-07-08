<?php

namespace App\Repositories;

use CodeIgniter\Database\BaseConnection;
use CodeIgniter\Database\ConnectionInterface;

/**
 * Generates atomic, gap-free per-day sequence numbers for booking numbers
 * (e.g. PB20260703-00001). Uses INSERT ... ON DUPLICATE KEY UPDATE with a
 * row lock so concurrent requests on the same day never collide.
 */
class BookingSequenceRepository
{
    protected ConnectionInterface|BaseConnection $db;

    public function __construct()
    {
        $this->db = db_connect();
    }

    /**
     * MUST be called inside an open transaction. Returns the next sequential
     * number (starting at 1) for the given date.
     */
    public function nextNumber(string $date): int
    {
        $this->db->query(
            'INSERT INTO booking_sequences (booking_date, last_number) VALUES (?, 1)
             ON DUPLICATE KEY UPDATE last_number = last_number + 1',
            [$date]
        );

        $row = $this->db->query(
            'SELECT last_number FROM booking_sequences WHERE booking_date = ? FOR UPDATE',
            [$date]
        )->getRowArray();

        return (int) ($row['last_number'] ?? 1);
    }
}
