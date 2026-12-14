<?php

namespace Tests\Feature;

use App\Services\StockFreshnessService;
use Carbon\CarbonImmutable;
use Tests\TestCase;

/**
 * Module 3, Feature 9: stale stock is labelled as unconfirmed.
 * Without saved settings the defaults (24 hours) are used.
 */
class StockFreshnessServiceTest extends TestCase
{
    public function test_recent_stock_is_confirmed_and_old_stock_is_unconfirmed(): void
    {
        $freshness = new StockFreshnessService();
        $now = CarbonImmutable::parse('2026-12-12 12:00:00', 'UTC');

        $fresh = $freshness->classify($now->subHours(3), $now);
        $this->assertTrue($fresh['confirmed']);
        $this->assertSame('Confirmed', $fresh['label']);
        $this->assertSame('Updated 3 hours ago', $fresh['updated_label']);

        $this->assertTrue($freshness->classify($now->subHours(24), $now)['confirmed']);

        $stale = $freshness->classify($now->subHours(25), $now);
        $this->assertFalse($stale['confirmed']);
        $this->assertSame('Unconfirmed', $stale['label']);
        $this->assertSame('Updated 1 day ago', $stale['updated_label']);

        $this->assertFalse($freshness->classify(null, $now)['confirmed']);
    }

    public function test_defaults_are_used_when_no_settings_are_saved(): void
    {
        $freshness = new StockFreshnessService();

        $this->assertSame(24, $freshness->confirmedWithinHours());
        $this->assertSame([24, 72, 168], $freshness->filterOptionsHours());
    }

    public function test_threshold_values_are_cleaned_and_described(): void
    {
        $freshness = new StockFreshnessService();

        $this->assertSame([24, 72, 168], $freshness->cleanOptions(['72', 24, 24, 0, 999, 'x', 1.5, 168]));
        $this->assertSame('24 hours', $freshness->describeHours(24));
        $this->assertSame('3 days', $freshness->describeHours(72));
        $this->assertSame('1 week', $freshness->describeHours(168));
    }
}
