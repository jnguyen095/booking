<?php

namespace App\Services;

use App\Repositories\PricingRuleRepository;

/**
 * Module 4 - Pricing Management. All price calculation happens server-side
 * only (Business Rule #9) - the client never sends a price.
 *
 * Supports weekday/weekend/holiday/custom-date pricing plus peak/off-peak
 * price bands within a day. A single booking may span multiple price bands
 * (e.g. 16:30-18:00 crossing a 17:00 peak-hour boundary); the price is
 * calculated per-segment and summed.
 */
class PricingService
{
    protected PricingRuleRepository $rules;
    protected SettingService $settings;

    public function __construct()
    {
        $this->rules    = new PricingRuleRepository();
        $this->settings = new SettingService();
    }

    /**
     * @return array{subtotal: float, duration_hours: float, average_price_per_hour: float, breakdown: list<array>}
     */
    public function calculate(?int $courtId, string $date, string $startTime, string $endTime): array
    {
        $startTime = $this->normalizeTime($startTime);
        $endTime   = $this->normalizeTime($endTime);

        $applicable = $this->resolveRulesForDate($courtId, $date);
        $segments   = $this->buildSegments($startTime, $endTime, $applicable, $courtId);

        $subtotal       = 0.0;
        $durationHours  = 0.0;
        $breakdown      = [];

        foreach ($segments as $segment) {
            $hours   = $this->hoursBetween($segment['start'], $segment['end']);
            $amount  = round($hours * $segment['price'], 2);
            $subtotal += $amount;
            $durationHours += $hours;

            $breakdown[] = [
                'start_time' => $segment['start'],
                'end_time'   => $segment['end'],
                'hours'      => $hours,
                'price_per_hour' => $segment['price'],
                'amount'     => $amount,
                'rule_name'  => $segment['rule_name'],
            ];
        }

        return [
            'subtotal'                => round($subtotal, 2),
            'duration_hours'          => round($durationHours, 2),
            'average_price_per_hour'  => $durationHours > 0 ? round($subtotal / $durationHours, 2) : 0.0,
            'breakdown'               => $breakdown,
        ];
    }

    /**
     * Filters active pricing rules down to those relevant for the given
     * calendar date, applying specificity precedence:
     * custom_date > holiday > weekend/weekday.
     */
    protected function resolveRulesForDate(?int $courtId, string $date): array
    {
        $all = $this->rules->getApplicableRules($courtId, $date);

        $custom = array_filter($all, static fn ($r) => $r['day_type'] === 'custom_date' && $r['custom_date'] === $date);
        if ($custom !== []) {
            return array_values($custom);
        }

        $holiday = array_filter($all, static fn ($r) => $r['day_type'] === 'holiday' && $r['custom_date'] === $date);
        if ($holiday !== []) {
            return array_values($holiday);
        }

        $isWeekend = in_array((int) date('N', strtotime($date)), [6, 7], true);
        $dayType   = $isWeekend ? 'weekend' : 'weekday';

        return array_values(array_filter($all, static fn ($r) => $r['day_type'] === $dayType));
    }

    /**
     * Splits [startTime, endTime) into contiguous segments, each priced by
     * the highest-priority (and most court-specific) matching rule.
     */
    protected function buildSegments(string $startTime, string $endTime, array $rules, ?int $courtId): array
    {
        $breakpoints = [$startTime, $endTime];
        foreach ($rules as $rule) {
            if ($rule['start_time'] > $startTime && $rule['start_time'] < $endTime) {
                $breakpoints[] = $rule['start_time'];
            }
            if ($rule['end_time'] > $startTime && $rule['end_time'] < $endTime) {
                $breakpoints[] = $rule['end_time'];
            }
        }
        $breakpoints = array_values(array_unique($breakpoints));
        sort($breakpoints);

        $defaultPrice = (float) $this->settings->get('default_price_per_hour', '0');
        $segments     = [];

        for ($i = 0; $i < count($breakpoints) - 1; $i++) {
            $segStart = $breakpoints[$i];
            $segEnd   = $breakpoints[$i + 1];

            $matching = array_values(array_filter(
                $rules,
                static fn ($r) => $r['start_time'] <= $segStart && $r['end_time'] >= $segEnd
            ));

            usort($matching, static function ($a, $b) use ($courtId) {
                $aSpecific = ($courtId !== null && (int) $a['court_id'] === $courtId) ? 1 : 0;
                $bSpecific = ($courtId !== null && (int) $b['court_id'] === $courtId) ? 1 : 0;
                if ($aSpecific !== $bSpecific) {
                    return $bSpecific <=> $aSpecific;
                }

                return ($b['priority'] ?? 0) <=> ($a['priority'] ?? 0);
            });

            $best = $matching[0] ?? null;

            $segments[] = [
                'start'     => $segStart,
                'end'       => $segEnd,
                'price'     => $best ? (float) $best['price'] : $defaultPrice,
                'rule_name' => $best ? ($best['name'] ?? day_type_label($best['day_type'])) : 'Giá mặc định',
            ];
        }

        return $segments;
    }

    protected function hoursBetween(string $start, string $end): float
    {
        $startSeconds = strtotime("1970-01-01 {$start}");
        $endSeconds   = strtotime("1970-01-01 {$end}");

        return round(($endSeconds - $startSeconds) / 3600, 4);
    }

    protected function normalizeTime(string $time): string
    {
        return strlen($time) === 5 ? $time . ':00' : $time;
    }
}
