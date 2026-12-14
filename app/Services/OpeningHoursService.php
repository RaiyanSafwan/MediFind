<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Reads a branch's weekly opening hours.
 *
 * day_of_week follows Carbon: 0 = Sunday ... 6 = Saturday.
 * A closing time at or before the opening time means the branch
 * stays open past midnight (for example 20:00 - 02:00).
 * The same opening and closing time means open 24 hours.
 */
class OpeningHoursService
{
    public const DAY_NAMES = [
        0 => 'Sunday',
        1 => 'Monday',
        2 => 'Tuesday',
        3 => 'Wednesday',
        4 => 'Thursday',
        5 => 'Friday',
        6 => 'Saturday',
    ];

    /**
     * Display order for the weekly table (Saturday first, as in Bangladesh).
     */
    public const DISPLAY_ORDER = [6, 0, 1, 2, 3, 4, 5];

    public function now(): CarbonImmutable
    {
        return CarbonImmutable::now(config('medifind.timezone', 'Asia/Dhaka'));
    }

    /**
     * Opening hours keyed by day of week.
     *
     * @param  iterable  $hours  rows with day_of_week, opens_at, closes_at, is_closed
     * @return array<int, array{is_closed: bool, opens_at: ?string, closes_at: ?string}>
     */
    public function byDay(iterable $hours): array
    {
        $days = [];

        foreach ($hours as $row) {
            $row = (array) ($row instanceof \Illuminate\Database\Eloquent\Model ? $row->getAttributes() : $row);

            $days[(int) $row['day_of_week']] = [
                'is_closed' => (bool) $row['is_closed'],
                'opens_at' => $row['opens_at'] ? substr($row['opens_at'], 0, 5) : null,
                'closes_at' => $row['closes_at'] ? substr($row['closes_at'], 0, 5) : null,
            ];
        }

        ksort($days);

        return $days;
    }

    public function hasPublishedHours(iterable $hours): bool
    {
        return count($this->byDay($hours)) > 0;
    }

    /**
     * Whether the branch is open at the given moment.
     * Returns null when the branch has not published its hours.
     */
    public function isOpenAt(iterable $hours, CarbonInterface $moment): ?bool
    {
        $days = $this->byDay($hours);

        if ($days === []) {
            return null;
        }

        $time = $moment->format('H:i');
        $today = $days[$moment->dayOfWeek] ?? null;
        $yesterday = $days[($moment->dayOfWeek + 6) % 7] ?? null;

        if ($today && !$today['is_closed']) {
            if ($this->isAllDay($today)) {
                return true;
            }

            if ($this->isOvernight($today)) {
                if ($time >= $today['opens_at']) {
                    return true;
                }
            } elseif ($time >= $today['opens_at'] && $time < $today['closes_at']) {
                return true;
            }
        }

        // Still open from yesterday's late-night hours?
        if (
            $yesterday &&
            !$yesterday['is_closed'] &&
            !$this->isAllDay($yesterday) &&
            $this->isOvernight($yesterday) &&
            $time < $yesterday['closes_at']
        ) {
            return true;
        }

        return false;
    }

    /**
     * Short status for listings, for example
     * "Open now · closes 10:00 PM" or "Closed · opens 9:00 AM tomorrow".
     *
     * @return array{state: string, label: string}
     */
    public function status(iterable $hours, ?CarbonInterface $moment = null): array
    {
        $moment = $moment ?? $this->now();
        $days = $this->byDay($hours);

        if ($days === []) {
            return ['state' => 'unknown', 'label' => 'Opening hours not published'];
        }

        if ($this->isOpenAt($this->asRows($days), $moment)) {
            $closing = $this->closingTime($days, $moment);

            return [
                'state' => 'open',
                'label' => $closing === null ? 'Open 24 hours' : 'Open now · closes ' . $this->formatTime($closing),
            ];
        }

        $next = $this->nextOpening($days, $moment);

        return [
            'state' => 'closed',
            'label' => $next === null ? 'Closed' : 'Closed · opens ' . $next,
        ];
    }

    /**
     * Weekly table rows in display order.
     *
     * @return array<int, array{day: string, hours: string, is_today: bool}>
     */
    public function weeklyTable(iterable $hours, ?CarbonInterface $moment = null): array
    {
        $moment = $moment ?? $this->now();
        $days = $this->byDay($hours);
        $rows = [];

        foreach (self::DISPLAY_ORDER as $day) {
            $rows[] = [
                'day' => self::DAY_NAMES[$day],
                'hours' => $this->describeDay($days[$day] ?? null),
                'is_today' => $moment->dayOfWeek === $day,
            ];
        }

        return $rows;
    }

    public function describeDay(?array $day): string
    {
        if ($day === null) {
            return 'Not published';
        }

        if ($day['is_closed']) {
            return 'Closed';
        }

        if ($this->isAllDay($day)) {
            return 'Open 24 hours';
        }

        return $this->formatTime($day['opens_at']) . ' – ' . $this->formatTime($day['closes_at']);
    }

    public function formatTime(string $time): string
    {
        return CarbonImmutable::createFromFormat('H:i', substr($time, 0, 5))->format('g:i A');
    }

    private function isAllDay(array $day): bool
    {
        return $day['opens_at'] === $day['closes_at'];
    }

    private function isOvernight(array $day): bool
    {
        return $day['closes_at'] < $day['opens_at'];
    }

    private function asRows(array $days): array
    {
        $rows = [];

        foreach ($days as $dayOfWeek => $day) {
            $rows[] = ['day_of_week' => $dayOfWeek] + $day;
        }

        return $rows;
    }

    /**
     * Closing time for the period that is open at $moment,
     * or null when the branch is open 24 hours.
     */
    private function closingTime(array $days, CarbonInterface $moment): ?string
    {
        $time = $moment->format('H:i');
        $today = $days[$moment->dayOfWeek] ?? null;
        $yesterday = $days[($moment->dayOfWeek + 6) % 7] ?? null;

        if ($today && !$today['is_closed']) {
            if ($this->isAllDay($today)) {
                return null;
            }

            if ($time >= $today['opens_at']) {
                return $today['closes_at'];
            }
        }

        return $yesterday['closes_at'] ?? null;
    }

    /**
     * When the branch next opens, as "9:00 AM", "9:00 AM tomorrow"
     * or "9:00 AM Monday". Null when it never opens.
     */
    private function nextOpening(array $days, CarbonInterface $moment): ?string
    {
        $time = $moment->format('H:i');

        for ($offset = 0; $offset <= 7; $offset++) {
            $dayOfWeek = ($moment->dayOfWeek + $offset) % 7;
            $day = $days[$dayOfWeek] ?? null;

            if (!$day || $day['is_closed']) {
                continue;
            }

            if ($offset === 0 && $day['opens_at'] <= $time) {
                continue;
            }

            $when = $this->formatTime($day['opens_at']);

            if ($offset === 0) {
                return $when;
            }

            if ($offset === 1) {
                return $when . ' tomorrow';
            }

            return $when . ' ' . self::DAY_NAMES[$dayOfWeek];
        }

        return null;
    }
}
