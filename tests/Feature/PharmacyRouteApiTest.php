<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Feature 4: request checks on the route API.
 *
 * The request is validated before any database lookup,
 * so these tests need no database and no internet.
 */
class PharmacyRouteApiTest extends TestCase
{
    public function test_an_unknown_travel_mode_is_rejected(): void
    {
        $response = $this->getJson(
            '/api/pharmacies/1/route?origin_lat=23.7373&origin_lng=90.3962&mode=plane'
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['mode']);
    }

    public function test_a_starting_point_is_required(): void
    {
        $response = $this->getJson('/api/pharmacies/1/route?mode=walking');

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['origin_lat', 'origin_lng']);
    }

    public function test_coordinates_must_be_valid(): void
    {
        $response = $this->getJson(
            '/api/pharmacies/1/route?origin_lat=123&origin_lng=500&mode=driving'
        );

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['origin_lat', 'origin_lng']);
    }
}
