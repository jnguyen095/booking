<?php

namespace App\Services;

use App\Repositories\BookingRepository;
use App\Repositories\CustomerRepository;

/**
 * Module 11 - Customer Management. No customer login/account is required;
 * customers are identified and searched by phone number.
 */
class CustomerService
{
    protected CustomerRepository $customers;
    protected BookingRepository $bookings;

    public function __construct()
    {
        $this->customers = new CustomerRepository();
        $this->bookings  = new BookingRepository();
    }

    public function find(int $id): ?array
    {
        return $this->customers->find($id);
    }

    public function paginate(int $perPage, array $filters = []): array
    {
        return $this->customers->paginate($perPage, $filters);
    }

    public function bookingHistory(int $customerId): array
    {
        return $this->bookings->forCustomer($customerId);
    }

    public function totalSpending(int $customerId): float
    {
        return $this->bookings->customerTotalSpending($customerId);
    }

    public function updateNotes(int $customerId, string $notes): bool
    {
        return $this->customers->update($customerId, ['notes' => $notes]);
    }

    public function setBlacklist(int $customerId, bool $blacklisted, ?string $reason = null): bool
    {
        return $this->customers->update($customerId, [
            'is_blacklisted'   => $blacklisted ? 1 : 0,
            'blacklist_reason' => $blacklisted ? $reason : null,
        ]);
    }

    public function getProfile(int $customerId): ?array
    {
        $customer = $this->customers->find($customerId);
        if (! $customer) {
            return null;
        }

        $customer['bookings']        = $this->bookingHistory($customerId);
        $customer['total_spending']  = $this->totalSpending($customerId);
        $customer['bookings_count']  = count($customer['bookings']);

        return $customer;
    }
}
