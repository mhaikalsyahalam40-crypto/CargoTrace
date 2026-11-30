<?php

namespace Tests\Concerns;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\User;

trait CreatesCargoTraceData
{
    protected function makeUser(string $role = 'customer', array $overrides = []): User
    {
        return User::factory()->create(array_merge([
            'role' => $role,
        ], $overrides));
    }

    protected function makeCarrier(array $overrides = []): Carrier
    {
        return Carrier::create(array_merge([
            'name' => 'Pacific Maritime Express',
            'contact_person' => 'Budi Santoso',
            'email' => 'ops-' . uniqid() . '@carrier.test',
            'phone' => '+62-21-5550100',
            'service_type' => 'Sea Freight',
            'is_active' => true,
        ], $overrides));
    }

    protected function makeLocation(string $name = 'Jakarta Port', array $overrides = []): Location
    {
        return Location::create(array_merge([
            'name' => $name,
            'city' => 'Jakarta',
            'country' => 'Indonesia',
            'address' => 'Jl. Raya Pelabuhan No. 1',
            'latitude' => -6.1066000,
            'longitude' => 106.8810000,
        ], $overrides));
    }

    protected function makeShipment(array $overrides = []): Shipment
    {
        $customer = $overrides['customer_id'] ?? $this->makeUser('customer')->id;
        $carrier = $overrides['carrier_id'] ?? $this->makeCarrier()->id;
        $origin = $overrides['origin_location_id'] ?? $this->makeLocation('Origin Port')->id;
        $destination = $overrides['destination_location_id'] ?? $this->makeLocation('Destination Port', [
            'city' => 'Surabaya',
            'latitude' => -7.2000000,
            'longitude' => 112.7333000,
        ])->id;

        return Shipment::create(array_merge([
            'shipment_number' => 'SHP-TEST-' . strtoupper(uniqid()),
            'customer_id' => $customer,
            'carrier_id' => $carrier,
            'origin_location_id' => $origin,
            'destination_location_id' => $destination,
            'cargo_type' => 'Electronics',
            'weight' => 150.00,
            'volume' => 4.50,
            'expected_departure_at' => now()->subDays(1),
            'expected_arrival_at' => now()->addDays(2),
            'estimated_arrival_at' => now()->addDays(2),
            'current_status' => 'created',
            'delay_minutes' => 0,
            'delay_severity' => null,
        ], $overrides));
    }
}
