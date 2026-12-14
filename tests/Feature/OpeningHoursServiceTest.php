<?php

namespace Tests\Feature;

use App\Services\OpeningHoursService;
use Carbon\CarbonImmutable;
use Tests\TestCase;

/**
 * Module 3, Features 8 and 9: opening hours and "open now" checks.
 * 12 December 2026 is a Saturday. No database needed.
 */
class OpeningHoursServiceTest extends TestCase
{
    private OpeningHoursService $hours;

    protected function setUp(): void
    {
        parent::setUp();

        $this->hours = new OpeningHoursService();
    }

    private function at(string $time): CarbonImmutable
    {
        return CarbonImmutable::parse($time, 'Asia/Dhaka');
    }

    /**
     * @param  array<int, array{0: string, 1: string}|null>  $days
     */
    private function week(array $days): array
    {
        $rows = [];

        foreach ($days as $day => $times) {
            $rows[] = [
                'day_of_week' => $day,
                'opens_at' => $times ? $times[0] . ':00' : null,
                'closes_at' => $times ? $times[1] . ':00' : null,
                'is_closed' => $times === null,
            ];
        }

        return $rows;
    }

    public function test_regular_hours(): void
    {
        $week = $this->week([6 => ['09:00', '22:00'], 0 => ['09:00', '22:00'], 5 => null]);

        $this->assertTrue($this->hours->isOpenAt($week, $this->at('2026-12-12 10:00')));
        $this->assertFalse($this->hours->isOpenAt($week, $this->at('2026-12-12 08:59')));
        $this->assertFalse($this->hours->isOpenAt($week, $this->at('2026-12-12 22:00')));
        $this->assertFalse($this->hours->isOpenAt($week, $this->at('2026-12-11 12:00')));
    }

    public function test_hours_past_midnight_and_open_24_hours(): void
    {
        $night = $this->week([6 => ['18:00', '02:00'], 0 => null]);

        $this->assertTrue($this->hours->isOpenAt($night, $this->at('2026-12-12 23:30')));
        $this->assertTrue($this->hours->isOpenAt($night, $this->at('2026-12-13 01:30')));
        $this->assertFalse($this->hours->isOpenAt($night, $this->at('2026-12-13 02:00')));

        $allDay = $this->week([6 => ['00:00', '00:00']]);

        $this->assertTrue($this->hours->isOpenAt($allDay, $this->at('2026-12-12 03:00')));
        $this->assertSame('Open 24 hours', $this->hours->status($allDay, $this->at('2026-12-12 03:00'))['label']);
    }

    public function test_status_labels(): void
    {
        $week = $this->week([6 => ['09:00', '22:00'], 0 => ['09:00', '22:00'], 5 => null]);

        $this->assertSame(
            ['state' => 'open', 'label' => 'Open now · closes 10:00 PM'],
            $this->hours->status($week, $this->at('2026-12-12 10:00'))
        );
        $this->assertSame('Closed · opens 9:00 AM', $this->hours->status($week, $this->at('2026-12-12 07:00'))['label']);
        $this->assertSame('Closed · opens 9:00 AM tomorrow', $this->hours->status($week, $this->at('2026-12-12 23:00'))['label']);
        $this->assertSame(
            ['state' => 'unknown', 'label' => 'Opening hours not published'],
            $this->hours->status([], $this->at('2026-12-12 10:00'))
        );
        $this->assertNull($this->hours->isOpenAt([], $this->at('2026-12-12 10:00')));
    }

    public function test_weekly_table_starts_on_saturday_and_marks_today(): void
    {
        $week = $this->week([6 => ['09:00', '22:00'], 5 => null]);
        $table = $this->hours->weeklyTable($week, $this->at('2026-12-12 10:00'));

        $this->assertCount(7, $table);
        $this->assertSame('Saturday', $table[0]['day']);
        $this->assertTrue($table[0]['is_today']);
        $this->assertSame('9:00 AM – 10:00 PM', $table[0]['hours']);
        $this->assertSame('Not published', $table[1]['hours']);
        $this->assertSame('Friday', $table[6]['day']);
        $this->assertSame('Closed', $table[6]['hours']);
    }
}
