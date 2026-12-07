<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Module 2 Feature 4: Pharmacy branch map page,
 * and the route finder page it links to.
 *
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

    public function test_map_page_has_search_filter_and_near_me(): void
    {
        $response = $this->get('/pharmacies/map');

        $response->assertOk();
        $response->assertSee('id="searchInput"', false);
        $response->assertSee('id="verificationFilter"', false);
        $response->assertSee('Verified locations only');
        $response->assertSee('Near me');
    }

    public function test_route_finder_links_back_to_the_map(): void
    {
        $response = $this->get('/pharmacies/route');

        $response->assertOk();
        $response->assertSee(route('pharmacy-map'));
    }

    public function test_route_finder_shows_travel_options(): void
    {
        $response = $this->get('/pharmacies/route');

        $response->assertOk();
        $response->assertSee('Travel Time & Distance');
        $response->assertSee('id="modeCards"', false);
        $response->assertSee("label: 'Car'", false);
        $response->assertSee("label: 'Bicycle'", false);
        $response->assertSee("label: 'Walking'", false);
    }
}
