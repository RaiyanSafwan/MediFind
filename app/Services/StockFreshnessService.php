<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

/**
 * Decides whether reported stock is confirmed (fresh) or unconfirmed (stale).
 *
 * The thresholds live in the system_settings table, so administrators
 * can change them without touching medicine identity or stock records.
 */
class StockFreshnessService
{
    public const CONFIRMED_HOURS_KEY = 'stock_confirmed_within_hours';
    public const FILTER_OPTIONS_KEY = 'stock_freshness_filter_hours';

    /** Allowed range for any threshold: 1 hour to 30 days. */
    public const MIN_HOURS = 1;
    public const MAX_HOURS = 720;

    private ?array $settings = null;

    /**
     * Stock updated within this many hours counts as confirmed.
     */
    public function confirmedWithinHours(): int
    {
        $value = $this->settings()[self::CONFIRMED_HOURS_KEY] ?? null;

        if (is_numeric($value) && $this->inRange((int) $value)) {
            return (int) $value;
        }

        return (int) config('medifind.stock_freshness.confirmed_within_hours', 24);
    }

    /**
     * "Updated within" choices offered to customers, in hours, sorted.
     *
     * @return int[]
     */
    public function filterOptionsHours(): array
    {
        $value = $this->settings()[self::FILTER_OPTIONS_KEY] ?? null;
        $options = is_string($value) ? json_decode($value, true) : null;

        if (!is_array($options)) {
            $options = config('medifind.stock_freshness.filter_options_hours', [24, 72, 168]);
        }

        return $this->cleanOptions($options);
    }

    /**
     * @param  array  $options
     * @return int[]
     */
    public function cleanOptions(array $options): array
    {
        $clean = [];

        foreach ($options as $hours) {
            if (is_numeric($hours) && (int) $hours == $hours && $this->inRange((int) $hours)) {
                $clean[] = (int) $hours;
            }
        }

        $clean = array_values(array_unique($clean));
        sort($clean);

        return $clean;
    }

    public function inRange(int $hours): bool
    {
        return $hours >= self::MIN_HOURS && $hours <= self::MAX_HOURS;
    }

    /**
     * Classify one stock record.
     *
     * @return array{confirmed: bool, label: string, updated_label: string, age_hours: ?float}
     */
    public function classify(?CarbonInterface $updatedAt, ?CarbonInterface $now = null): array
    {
        $now = $now ?? CarbonImmutable::now(config('medifind.timezone', 'Asia/Dhaka'));

        if ($updatedAt === null) {
            return [
                'confirmed' => false,
                'label' => 'Unconfirmed',
                'updated_label' => 'Stock update time not reported',
                'age_hours' => null,
            ];
        }

        $ageHours = max(0, $updatedAt->diffInSeconds($now, false)) / 3600;
        $confirmed = $ageHours <= $this->confirmedWithinHours();

        return [
            'confirmed' => $confirmed,
            'label' => $confirmed ? 'Confirmed' : 'Unconfirmed',
            'updated_label' => 'Updated ' . $this->ago($ageHours),
            'age_hours' => round($ageHours, 2),
        ];
    }

    /**
     * "within 24 hours", "within 3 days", "within 1 week".
     */
    public function describeHours(int $hours): string
    {
        if ($hours % 168 === 0) {
            $weeks = intdiv($hours, 168);
            return $weeks . ' ' . ($weeks === 1 ? 'week' : 'weeks');
        }

        if ($hours % 24 === 0 && $hours > 24) {
            $days = intdiv($hours, 24);
            return $days . ' days';
        }

        return $hours . ' ' . ($hours === 1 ? 'hour' : 'hours');
    }

    public function ago(float $hours): string
    {
        $minutes = (int) floor($hours * 60);

        if ($minutes < 1) {
            return 'just now';
        }

        if ($minutes < 60) {
            return $minutes . ' min ago';
        }

        $wholeHours = (int) floor($hours);

        if ($wholeHours < 24) {
            return $wholeHours . ' ' . ($wholeHours === 1 ? 'hour' : 'hours') . ' ago';
        }

        $days = (int) floor($hours / 24);

        return $days . ' ' . ($days === 1 ? 'day' : 'days') . ' ago';
    }

    /**
     * Save new thresholds. Only system_settings rows change.
     *
     * @param  int[]  $filterOptions
     */
    public function save(int $confirmedHours, array $filterOptions, ?int $userId): void
    {
        $now = CarbonImmutable::now(config('app.timezone', 'UTC'));

        $rows = [
            self::CONFIRMED_HOURS_KEY => [
                'value' => (string) $confirmedHours,
                'type' => 'integer',
                'description' => 'Stock updated within this many hours is shown as confirmed.',
            ],
            self::FILTER_OPTIONS_KEY => [
                'value' => json_encode(array_values($filterOptions)),
                'type' => 'json',
                'description' => 'Stock freshness choices (in hours) offered to customers when filtering search results.',
            ],
        ];

        DB::transaction(function () use ($rows, $userId, $now) {
            foreach ($rows as $key => $row) {
                $values = $row + ['updated_by' => $userId, 'updated_at' => $now];

                $updated = DB::table('system_settings')->where('key', $key)->update($values);

                if ($updated === 0 && !DB::table('system_settings')->where('key', $key)->exists()) {
                    DB::table('system_settings')->insert(
                        ['key' => $key] + $values + ['created_at' => $now]
                    );
                }
            }
        });

        $this->settings = null;
    }

    /**
     * @return array<string, string>
     */
    private function settings(): array
    {
        if ($this->settings === null) {
            try {
                $this->settings = DB::table('system_settings')
                    ->whereIn('key', [self::CONFIRMED_HOURS_KEY, self::FILTER_OPTIONS_KEY])
                    ->pluck('value', 'key')
                    ->all();
            } catch (\Throwable $e) {
                // Table not available (for example in tests): use defaults.
                $this->settings = [];
            }
        }

        return $this->settings;
    }
}
