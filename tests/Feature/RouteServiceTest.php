<?php

namespace Tests\Feature;

use App\Services\RouteService;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Feature 4: OpenRouteService route and distance.
 *
 * These tests fake the OpenRouteService API, so they need
 * no internet, no API key and no database.
 */
class RouteServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.openrouteservice.url' => 'https://api.heigit.org/openrouteservice',
            'services.openrouteservice.key' => 'test-key',
        ]);
    }

    public function test_it_returns_distance_duration_and_geometry(): void
    {
        Http::fake([
            'api.heigit.org/*' => Http::response([
                'features' => [
                    [
                        'geometry' => [
                            'type' => 'LineString',
                            'coordinates' => [
                                [90.3960, 23.7370],
                                [90.4060, 23.7800],
                            ],
                        ],
                        'properties' => [
                            'summary' => [
                                'distance' => 3250,
                                'duration' => 690,
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $route = app(RouteService::class)->getDrivingRoute(
            90.3960, 23.7370, 90.4060, 23.7800
        );

        $this->assertNotNull($route);
        $this->assertEquals(3.25, $route['distance_km']);
        $this->assertEquals(11.5, $route['duration_minutes']);
        $this->assertSame('LineString', $route['geometry']['type']);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/v2/directions/driving-car')
                && $request->hasHeader('Authorization', 'test-key');
        });
    }

    public function test_it_returns_null_when_the_provider_is_unavailable(): void
    {
        Http::fake([
            'api.heigit.org/*' => Http::response(
                ['error' => 'Service unavailable'],
                503
            ),
        ]);

        $route = app(RouteService::class)->getDrivingRoute(
            90.3960, 23.7370, 90.4060, 23.7800
        );

        $this->assertNull($route);
    }

    public function test_it_returns_null_when_no_route_is_found(): void
    {
        Http::fake([
            'api.heigit.org/*' => Http::response([
                'error' => [
                    'code' => 2010,
                    'message' => 'Could not find routable point',
                ],
            ], 404),
        ]);

        $route = app(RouteService::class)->getDrivingRoute(
            90.3960, 23.7370, 90.4060, 23.7800
        );

        $this->assertNull($route);
    }

    public function test_it_does_not_call_the_api_without_a_key(): void
    {
        config(['services.openrouteservice.key' => null]);

        Http::fake();

        $route = app(RouteService::class)->getDrivingRoute(
            90.3960, 23.7370, 90.4060, 23.7800
        );

        $this->assertNull($route);
        Http::assertNothingSent();
    }
}
