<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Module 3: route protection checks that need no database.
 */
class PharmacyDirectoryRoutesTest extends TestCase
{
    public function test_stock_freshness_settings_require_login(): void
    {
        $this->get('/admin/stock-freshness')->assertRedirect(route('login'));

        $this->put('/admin/stock-freshness', [
            'confirmed_within_hours' => 48,
            'filter_options' => '24, 48',
        ])->assertRedirect(route('login'));
    }

    public function test_branch_pages_only_accept_numeric_ids(): void
    {
        $this->get('/pharmacies/not-a-number')->assertNotFound();
    }
}
