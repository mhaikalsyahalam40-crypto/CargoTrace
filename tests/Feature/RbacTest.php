<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesCargoTraceData;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;
    use CreatesCargoTraceData;

    public function test_admin_can_access_admin_resources_and_audit_logs(): void
    {
        $admin = $this->makeUser('admin');
        $this->actingAs($admin);

        $this->assertTrue($admin->can('viewAny', User::class));
        $this->assertTrue($admin->can('viewAny', AuditLog::class));
        $this->assertTrue($admin->can('create', Carrier::class));
        $this->assertTrue($admin->can('create', Location::class));
        $this->assertTrue($admin->can('create', Shipment::class));

        $this->get('/admin/users')->assertOk();
        $this->get('/admin/audit-logs')->assertOk();
    }

    public function test_logistics_operator_cannot_access_admin_routes_or_manage_users(): void
    {
        $operator = $this->makeUser('logistics_operator');
        $this->actingAs($operator);

        $this->assertFalse($operator->can('viewAny', User::class));
        $this->assertFalse($operator->can('viewAny', AuditLog::class));
        $this->assertFalse($operator->can('create', Carrier::class));
        $this->assertTrue($operator->can('create', Shipment::class));
        $this->assertTrue($operator->can('create', TrackingEvent::class));
        $this->assertTrue($operator->can('create', ShipmentException::class));

        $this->get('/admin/users')->assertForbidden();
        $this->get('/admin/audit-logs')->assertForbidden();
        $this->get('/operator/dashboard')->assertOk();
    }

    public function test_customer_can_only_view_own_shipments_and_cannot_access_operator_or_admin_routes(): void
    {
        $customerA = $this->makeUser('customer');
        $customerB = $this->makeUser('customer');
        $ownShipment = $this->makeShipment(['customer_id' => $customerA->id]);
        $otherShipment = $this->makeShipment(['customer_id' => $customerB->id]);

        $this->actingAs($customerA);

        $this->assertTrue($customerA->can('view', $ownShipment));
        $this->assertFalse($customerA->can('view', $otherShipment));
        $this->assertFalse($customerA->can('create', Shipment::class));

        $this->get('/customer/dashboard')->assertOk();
        $this->get("/customer/shipments/{$ownShipment->id}")->assertOk();
        $this->get("/customer/shipments/{$otherShipment->id}")->assertForbidden();
        $this->get('/operator/shipments')->assertForbidden();
        $this->get('/admin/shipments')->assertForbidden();
    }

    public function test_all_sidebar_pages_render_without_error_for_each_role(): void
    {
        $admin = $this->makeUser('admin');
        $operator = $this->makeUser('logistics_operator');
        $customer = $this->makeUser('customer');
        $shipment = $this->makeShipment(['customer_id' => $customer->id]);

        $this->actingAs($admin);
        foreach ([
            '/admin/dashboard',
            '/admin/shipments',
            '/admin/carriers',
            '/admin/locations',
            "/admin/locations/{$shipment->origin_location_id}",
            '/admin/users',
            '/admin/shipment-exceptions',
            '/admin/notifications',
            '/admin/audit-logs',
            '/admin/settings',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($operator);
        foreach ([
            '/operator/dashboard',
            '/operator/shipments/create',
            '/operator/shipments',
            '/operator/tracking-events',
            '/operator/tracking-events/create',
            '/operator/shipment-exceptions',
            '/operator/shipment-exceptions/create',
            '/operator/carriers',
            '/operator/locations',
            "/operator/locations/{$shipment->origin_location_id}",
            '/operator/notifications',
        ] as $url) {
            $this->get($url)->assertOk();
        }

        $this->actingAs($customer);
        foreach ([
            '/customer/dashboard',
            '/customer/shipments',
            '/customer/track',
            '/customer/tracking-map',
            '/customer/notifications',
            '/profile',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
