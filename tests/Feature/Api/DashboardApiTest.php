<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class DashboardApiTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    public function test_dashboard_metrics_are_calculated_and_scoped_by_role(): void
    {
        $admin = $this->makeUser('admin');
        $customerA = $this->makeUser('customer');
        $customerB = $this->makeUser('customer');

        $this->makeShipment(['customer_id' => $customerA->id, 'current_status' => 'in_transit', 'delay_minutes' => 120]);
        $this->makeShipment(['customer_id' => $customerB->id, 'current_status' => 'delivered', 'delay_minutes' => 0]);

        Sanctum::actingAs($admin);
        $this->getJson('/api/dashboard/metrics')
            ->assertOk()
            ->assertJsonPath('stats.total_shipments', 2)
            ->assertJsonPath('stats.in_transit', 1)
            ->assertJsonPath('stats.delivered', 1)
            ->assertJsonPath('stats.delayed_shipments', 1);

        Sanctum::actingAs($customerA);
        $this->getJson('/api/dashboard/metrics')
            ->assertOk()
            ->assertJsonPath('stats.total_shipments', 1)
            ->assertJsonPath('stats.delayed_shipments', 1);
    }
}
