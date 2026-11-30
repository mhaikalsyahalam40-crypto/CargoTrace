<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class CarrierApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    public function test_authenticated_user_can_list_and_show_carriers(): void
    {
        $user = $this->makeUser('customer');
        $carrier = $this->makeCarrier(['name' => 'Garuda Cargo']);

        Sanctum::actingAs($user);

        $this->getJson('/api/carriers')
            ->assertOk()
            ->assertJsonPath('carriers.0.name', 'Garuda Cargo');

        $this->getJson("/api/carriers/{$carrier->id}")
            ->assertOk()
            ->assertJsonPath('carrier.id', $carrier->id);
    }
}
