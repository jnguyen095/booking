<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Low-level, deployment-time booking configuration (read from .env).
 * Business-editable settings (opening hours, booking interval, etc.) live in
 * the `settings` database table and are managed via SettingService so
 * managers can change them from the Admin Portal without a deploy.
 */
class Booking extends BaseConfig
{
    /**
     * Minutes a temporary slot lock is held before it automatically expires.
     */
    public int $lockDurationMinutes = 5;

    /**
     * Prefix used when generating booking numbers, e.g. PB20260703-00001.
     */
    public string $numberPrefix = 'PB';

    public int $maxLoginAttempts = 5;

    public int $loginLockoutMinutes = 15;
}
