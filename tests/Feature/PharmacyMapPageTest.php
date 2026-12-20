<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

/**
 * Module 2 Feature 4: Pharmacy branch map page,
 * and the route finder page it links to.
 *
 * The branch data itself comes from /api/pharmacies/map.
 * Both pages need a signed-in account.
 */
class PharmacyMapPageTest extends TestCase
{
    private function signIn(): void
    {
        // Not saved to the database: these tests run without one.
        $this->actingAs(new User([
            'name' => 'Test Customer',
            'email' => 'customer@medifind.test',
            'role' => 'customer',
            'is_active' => true,
        ]));
    }

    public function test_guests_are_asked_to_log_in_first(): void
    {
        $this->get('/pharmacies/map')->assertRedirect(route('login'));
        $this->get('/pharmacies/route')->assertRedirect(route('login'));
    }

    public function test_map_page_loads_with_legend_and_route_link(): void
    {
        $this->signIn();

        $response = $this->get('/pharmacies/map');

        $response->assertOk();
        $response->assertSee('id="map"', false);
        $response->assertSee('Location verified');
        $response->assertSee('Location not yet verified');
        $response->assertSee(route('pharmacy-route'));
    }

    public function test_map_page_has_search_filter_and_near_me(): void
    {
        $this->signIn();

        $response = $this->get('/pharmacies/map');

        $response->assertOk();
        $response->assertSee('id="searchInput"', false);
        $response->assertSee('id="verificationFilter"', false);
        $response->assertSee('Verified locations only');
        $response->assertSee('Near me');
    }

    public function test_route_finder_links_back_to_the_map(): void
    {
        $this->signIn();

        $response = $this->get('/pharmacies/route');

        $response->assertOk();
        $response->assertSee(route('pharmacy-map'));
    }

    public function test_route_finder_shows_travel_options(): void
    {
        $this->signIn();

        $response = $this->get('/pharmacies/route');

        $response->assertOk();
        $response->assertSee('Travel Time & Distance');
        $response->assertSee('id="modeCards"', false);
        $response->assertSee("label: 'Car'", false);
        $response->assertSee("label: 'Bicycle'", false);
        $response->assertSee("label: 'Walking'", false);
    }
}
