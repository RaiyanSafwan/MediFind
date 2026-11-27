<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Module 2 Feature 4: Pharmacy branch map page.
 *
 * Checks the page renders with the map, the legend for
 * unverified locations, and the link to the route finder.
 * The branch data itself comes from /api/pharmacies/map.
 */
class PharmacyMapPageTest extends TestCase
{
    public function test_map_page_loads_with_legend_and_route_link(): void
    {
        $response = $this->get('/pharmacies/map');

        $response->assertOk();
        $response->assertSee('id="map"', false);
        $response->assertSee('Location verified');
        $response->assertSee('Location not yet verified');
        $response->assertSee(route('pharmacy-route'));
    }

    public function test_route_finder_links_back_to_the_map(): void
    {
        $response = $this->get('/pharmacies/route');

        $response->assertOk();
        $response->assertSee(route('pharmacy-map'));
    }
}
