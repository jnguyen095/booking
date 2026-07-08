<?php

namespace App\Services;

use App\Repositories\BookingSequenceRepository;
use Config\Booking as BookingConfig;

/**
 * Generates unique booking numbers, e.g. PB20260703-00001 (Business Rule #4).
 * MUST be called from inside the same transaction as the booking insert.
 */
class BookingNumberService
{
    protected BookingSequenceRepository $sequences;
    protected string $prefix;

    public function __construct()
    {
        $this->sequences = new BookingSequenceRepository();
        $config           = config(BookingConfig::class);
        $this->prefix     = $config->numberPrefix;
    }

    public function generate(string $date): string
    {
        $number = $this->sequences->nextNumber($date);
        $compact = str_replace('-', '', $date);

        return sprintf('%s%s-%05d', $this->prefix, $compact, $number);
    }
}
