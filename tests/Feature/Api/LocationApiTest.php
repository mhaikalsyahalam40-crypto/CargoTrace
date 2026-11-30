<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class LocationApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    public function test_authenticated_user_can_list_show_and_geocode_locations_with_mocked_nominatim(): void
    {
        Http::fake([
            '*' => Http::response([
                [
                    'lat' => '-6.1066000',
                    'lon' => '106.8810000',
                    'display_name' => 'Port of Tanjung Priok, Jakarta, Indonesia',
                ],
            ], 200),
        ]);

        $user = $this->makeUser('logistics_operator');
        $location = $this->makeLocation('Tanjung Priok');

        Sanctum::actingAs($user);

        $this->getJson('/api/locations')
            ->assertOk()
            ->assertJsonPath('locations.0.name', 'Tanjung Priok');

        $this->getJson("/api/locations/{$location->id}")
            ->assertOk()
            ->assertJsonPath('location.id', $location->id);

        $this->postJson('/api/locations/geocode', [
            'address' => 'Port of Tanjung Priok, Jakarta',
        ])->assertOk()
            ->assertJsonPath('found', true)
            ->assertJsonPath('latitude', -6.1066);
    }
}
