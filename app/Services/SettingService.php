<?php

namespace App\Services;

use App\Repositories\SettingRepository;

/**
 * Module 16 - System Settings. Business-editable configuration stored in the
 * `settings` table, with sane defaults used when a key has not been set yet.
 */
class SettingService
{
    protected SettingRepository $repository;

    protected array $defaults = [
        'opening_time'               => '06:00',
        'closing_time'               => '22:00',
        'booking_interval_minutes'   => '30',
        'min_booking_duration_minutes' => '30',
        'max_booking_duration_minutes' => '180',
        'advance_booking_days'       => '30',
        'cancellation_cutoff_hours'  => '2',
        'currency'                   => 'VND',
        'currency_symbol'            => 'đ',
        'company_name'                => 'Pickleball Court Booking',
        'company_phone'               => '',
        'company_email'                => '',
        'company_address'              => '',
        'guest_recurring_booking_enabled' => '0',
        'pending_booking_expiry_minutes' => '15',
    ];

    public function __construct()
    {
        $this->repository = new SettingRepository();
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $value = $this->repository->get($key);

        if ($value !== null) {
            return $value;
        }

        return $default ?? ($this->defaults[$key] ?? null);
    }

    public function getInt(string $key): int
    {
        return (int) $this->get($key);
    }

    public function getBool(string $key): bool
    {
        return (bool) (int) $this->get($key);
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $this->repository->set($key, $value, $group);
    }

    public function setMany(array $values, string $group = 'general'): void
    {
        foreach ($values as $key => $value) {
            $this->set($key, $value, $group);
        }
    }

    /**
     * Returns every setting with defaults applied, for the settings edit form.
     */
    public function all(): array
    {
        $stored = $this->repository->all();

        return array_merge($this->defaults, $stored);
    }

    public function defaults(): array
    {
        return $this->defaults;
    }
}
