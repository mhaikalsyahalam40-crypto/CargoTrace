<?php

namespace Database\Seeders;

use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\ShipmentItem;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Notifications\ShipmentUpdateNotification;
use App\Services\EtaService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed realistic, idempotent CargoTrace demonstration data.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@cargotrace.test'],
            [
                'name' => 'CargoTrace Admin',
                'phone' => '+62-21-555-0100',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $operator = User::updateOrCreate(
            ['email' => 'operator@cargotrace.test'],
            [
                'name' => 'Logistics Operator',
                'phone' => '+62-21-555-0101',
                'password' => Hash::make('password'),
                'role' => 'logistics_operator',
                'email_verified_at' => now(),
            ]
        );

        $customer1 = User::updateOrCreate(
            ['email' => 'customer1@cargotrace.test'],
            [
                'name' => 'Nusantara Electronics',
                'phone' => '+62-21-555-0201',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        $customer2 = User::updateOrCreate(
            ['email' => 'customer2@cargotrace.test'],
            [
                'name' => 'Pacific Agro Exports',
                'phone' => '+62-31-555-0202',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        $carriers = [
            'maersk' => Carrier::firstOrCreate(
                ['name' => 'Maersk Ocean Line'],
                [
                    'contact_person' => 'Hendrik Van Dijk',
                    'email' => 'ops@maersk-demo.test',
                    'phone' => '+65-6323-8800',
                    'service_type' => 'Ocean Freight',
                    'is_active' => true,
                ]
            ),
            'dhl' => Carrier::firstOrCreate(
                ['name' => 'DHL Global Forwarding'],
                [
                    'contact_person' => 'Siti Rahmawati',
                    'email' => 'airfreight@dhl-demo.test',
                    'phone' => '+62-21-7917-3300',
                    'service_type' => 'Air Freight',
                    'is_active' => true,
                ]
            ),
            'cma' => Carrier::firstOrCreate(
                ['name' => 'CMA CGM Express'],
                [
                    'contact_person' => 'Pierre Laurent',
                    'email' => 'support@cmacgm-demo.test',
                    'phone' => '+33-4-8891-9000',
                    'service_type' => 'Container Shipping',
                    'is_active' => true,
                ]
            ),
        ];

        $locations = [
            'jakarta' => Location::firstOrCreate(
                ['name' => 'Port of Tanjung Priok', 'city' => 'Jakarta'],
                [
                    'country' => 'Indonesia',
                    'address' => 'Jl. Raya Pelabuhan No. 9, Tanjung Priok',
                    'latitude' => -6.1025000,
                    'longitude' => 106.8833000,
                ]
            ),
            'singapore' => Location::firstOrCreate(
                ['name' => 'PSA Singapore Terminal', 'city' => 'Singapore'],
                [
                    'country' => 'Singapore',
                    'address' => '460 Alexandra Road, PSA Building',
                    'latitude' => 1.2644000,
                    'longitude' => 103.8220000,
                ]
            ),
            'rotterdam' => Location::firstOrCreate(
                ['name' => 'Port of Rotterdam', 'city' => 'Rotterdam'],
                [
                    'country' => 'Netherlands',
                    'address' => 'Wilhelminakade 909, Rotterdam',
                    'latitude' => 51.9244000,
                    'longitude' => 4.4777000,
                ]
            ),
            'surabaya' => Location::firstOrCreate(
                ['name' => 'Port of Tanjung Perak', 'city' => 'Surabaya'],
                [
                    'country' => 'Indonesia',
                    'address' => 'Jl. Perak Timur No. 620',
                    'latitude' => -7.2008000,
                    'longitude' => 112.7327000,
                ]
            ),
            'sydney' => Location::firstOrCreate(
                ['name' => 'Port Botany Terminal', 'city' => 'Sydney'],
                [
                    'country' => 'Australia',
                    'address' => 'Friendship Road, Port Botany NSW',
                    'latitude' => -33.9722000,
                    'longitude' => 151.2194000,
                ]
            ),
            'los_angeles' => Location::firstOrCreate(
                ['name' => 'Port of Los Angeles', 'city' => 'Los Angeles'],
                [
                    'country' => 'United States',
                    'address' => '425 S Palos Verdes St, San Pedro, CA',
                    'latitude' => 33.7405000,
                    'longitude' => -118.2720000,
                ]
            ),
        ];

        $etaService = app(EtaService::class);

        $seedShipments = [
            [
                'shipment_number' => 'CT-20261120-DEMO01',
                'customer_id' => $customer1->id,
                'carrier_id' => $carriers['maersk']->id,
                'origin_location_id' => $locations['jakarta']->id,
                'destination_location_id' => $locations['rotterdam']->id,
                'cargo_type' => 'Industrial Electronics',
                'weight' => 1450.50,
                'volume' => 12.40,
                'expected_departure_at' => now()->subDays(10),
                'expected_arrival_at' => now()->addDays(2),
                'estimated_arrival_at' => now()->addDays(2)->addHours(14), // 14h delay -> MEDIUM
                'current_status' => 'in_transit',
                'items' => [
                    ['item_name' => 'PLC Control Units', 'description' => 'Palletized industrial controllers', 'quantity' => 24, 'weight' => 950.50, 'volume' => 8.00, 'declared_value' => 48000],
                    ['item_name' => 'Power Inverters', 'description' => 'High-voltage modules', 'quantity' => 12, 'weight' => 500.00, 'volume' => 4.40, 'declared_value' => 22000],
                ],
                'events' => [
                    ['event_type' => 'shipment_created', 'status' => 'created', 'location' => 'jakarta', 'hours_ago' => 240, 'desc' => 'Shipment order registered in CargoTrace.'],
                    ['event_type' => 'booking_confirmed', 'status' => 'booked', 'location' => 'jakarta', 'hours_ago' => 230, 'desc' => 'Vessel slot confirmed with Maersk Ocean Line.'],
                    ['event_type' => 'picked_up', 'status' => 'picked_up', 'location' => 'jakarta', 'hours_ago' => 216, 'desc' => 'Container sealed and gated in at Tanjung Priok.'],
                    ['event_type' => 'in_transit', 'status' => 'in_transit', 'location' => 'singapore', 'hours_ago' => 120, 'desc' => 'Transshipment completed at PSA Singapore Terminal.'],
                ],
                'exceptions' => [
                    ['exception_type' => 'PORT_CONGESTION', 'severity' => 'medium', 'status' => 'INVESTIGATING', 'hours_ago' => 96, 'desc' => 'Berth congestion at transshipment hub extended vessel turnaround by 14 hours.'],
                ],
            ],
            [
                'shipment_number' => 'CT-20261122-DEMO02',
                'customer_id' => $customer1->id,
                'carrier_id' => $carriers['dhl']->id,
                'origin_location_id' => $locations['jakarta']->id,
                'destination_location_id' => $locations['singapore']->id,
                'cargo_type' => 'Medical Diagnostics',
                'weight' => 320.00,
                'volume' => 2.50,
                'expected_departure_at' => now()->subDays(5),
                'expected_arrival_at' => now()->subDays(2),
                'estimated_arrival_at' => now()->subDays(2)->subHours(1),
                'delivered_at' => now()->subDays(2)->subHours(1),
                'current_status' => 'delivered',
                'items' => [
                    ['item_name' => 'Lab Analyzers', 'description' => 'Shock-monitored medical crates', 'quantity' => 4, 'weight' => 320.00, 'volume' => 2.50, 'declared_value' => 64000],
                ],
                'events' => [
                    ['event_type' => 'shipment_created', 'status' => 'created', 'location' => 'jakarta', 'hours_ago' => 120, 'desc' => 'Shipment created.'],
                    ['event_type' => 'booking_confirmed', 'status' => 'booked', 'location' => 'jakarta', 'hours_ago' => 115, 'desc' => 'Air cargo booking confirmed.'],
                    ['event_type' => 'picked_up', 'status' => 'picked_up', 'location' => 'jakarta', 'hours_ago' => 108, 'desc' => 'Picked up by DHL courier.'],
                    ['event_type' => 'in_transit', 'status' => 'in_transit', 'location' => 'singapore', 'hours_ago' => 72, 'desc' => 'Arrived in Singapore customs facility.'],
                    ['event_type' => 'delivered', 'status' => 'delivered', 'location' => 'singapore', 'hours_ago' => 49, 'desc' => 'Signed and delivered on schedule.'],
                ],
                'exceptions' => [],
            ],
            [
                'shipment_number' => 'CT-20261124-DEMO03',
                'customer_id' => $customer2->id,
                'carrier_id' => $carriers['cma']->id,
                'origin_location_id' => $locations['surabaya']->id,
                'destination_location_id' => $locations['los_angeles']->id,
                'cargo_type' => 'Processed Coffee Beans',
                'weight' => 4800.00,
                'volume' => 28.00,
                'expected_departure_at' => now()->subDays(6),
                'expected_arrival_at' => now()->addDays(4),
                'estimated_arrival_at' => now()->addDays(5)->addHours(6), // 30h delay -> HIGH
                'current_status' => 'in_transit',
                'items' => [
                    ['item_name' => 'Arabica Green Beans', 'description' => '60kg burlap sacks on pallets', 'quantity' => 80, 'weight' => 4800.00, 'volume' => 28.00, 'declared_value' => 36000],
                ],
                'events' => [
                    ['event_type' => 'shipment_created', 'status' => 'created', 'location' => 'surabaya', 'hours_ago' => 144, 'desc' => 'Export shipment created.'],
                    ['event_type' => 'booking_confirmed', 'status' => 'booked', 'location' => 'surabaya', 'hours_ago' => 136, 'desc' => 'Container booking confirmed.'],
                    ['event_type' => 'picked_up', 'status' => 'picked_up', 'location' => 'surabaya', 'hours_ago' => 124, 'desc' => 'Loaded at Tanjung Perak terminal.'],
                    ['event_type' => 'in_transit', 'status' => 'in_transit', 'location' => 'singapore', 'hours_ago' => 60, 'desc' => 'Customs hold inspection initiated at transit port.'],
                ],
                'exceptions' => [
                    ['exception_type' => 'CUSTOMS_HOLD', 'severity' => 'high', 'status' => 'OPEN', 'hours_ago' => 58, 'desc' => 'Phytosanitary certificate verification required by customs authority.'],
                ],
            ],
            [
                'shipment_number' => 'CT-20261127-DEMO04',
                'customer_id' => $customer2->id,
                'carrier_id' => $carriers['maersk']->id,
                'origin_location_id' => $locations['surabaya']->id,
                'destination_location_id' => $locations['sydney']->id,
                'cargo_type' => 'Organic Cocoa Powder',
                'weight' => 1200.00,
                'volume' => 8.50,
                'expected_departure_at' => now()->addDay(),
                'expected_arrival_at' => now()->addDays(7),
                'estimated_arrival_at' => now()->addDays(7)->addHours(4), // 4h delay -> LOW
                'current_status' => 'booked',
                'items' => [
                    ['item_name' => 'Cocoa Bulk Bags', 'description' => 'Food-grade moisture sealed', 'quantity' => 20, 'weight' => 1200.00, 'volume' => 8.50, 'declared_value' => 15000],
                ],
                'events' => [
                    ['event_type' => 'shipment_created', 'status' => 'created', 'location' => 'surabaya', 'hours_ago' => 30, 'desc' => 'Shipment registered.'],
                    ['event_type' => 'booking_confirmed', 'status' => 'booked', 'location' => 'surabaya', 'hours_ago' => 18, 'desc' => 'Vessel booking confirmed; minor berth reschedule (+4h).'],
                ],
                'exceptions' => [
                    ['exception_type' => 'DOCUMENTATION_ISSUE', 'severity' => 'low', 'status' => 'RESOLVED', 'hours_ago' => 16, 'desc' => 'Commercial invoice HS code corrected before gate-in.'],
                ],
            ],
            [
                'shipment_number' => 'CT-20261129-DEMO05',
                'customer_id' => $customer1->id,
                'carrier_id' => $carriers['dhl']->id,
                'origin_location_id' => $locations['jakarta']->id,
                'destination_location_id' => $locations['sydney']->id,
                'cargo_type' => 'Server Rack Hardware',
                'weight' => 680.00,
                'volume' => 5.10,
                'expected_departure_at' => now()->addDays(2),
                'expected_arrival_at' => now()->addDays(5),
                'estimated_arrival_at' => now()->addDays(5),
                'current_status' => 'created',
                'items' => [
                    ['item_name' => '2U Rack Servers', 'description' => 'Anti-static crated units', 'quantity' => 10, 'weight' => 680.00, 'volume' => 5.10, 'declared_value' => 52000],
                ],
                'events' => [],
                'exceptions' => [],
            ],
        ];

        foreach ($seedShipments as $row) {
            $shipment = Shipment::firstOrCreate(
                ['shipment_number' => $row['shipment_number']],
                [
                    'customer_id' => $row['customer_id'],
                    'carrier_id' => $row['carrier_id'],
                    'origin_location_id' => $row['origin_location_id'],
                    'destination_location_id' => $row['destination_location_id'],
                    'cargo_type' => $row['cargo_type'],
                    'weight' => $row['weight'],
                    'volume' => $row['volume'],
                    'expected_departure_at' => $row['expected_departure_at'],
                    'expected_arrival_at' => $row['expected_arrival_at'],
                    'estimated_arrival_at' => $row['estimated_arrival_at'],
                    'delivered_at' => $row['delivered_at'] ?? null,
                    'current_status' => $row['current_status'],
                ]
            );

            $etaService->syncShipment($shipment);

            if ($shipment->items()->count() === 0) {
                foreach ($row['items'] as $item) {
                    ShipmentItem::create([
                        'shipment_id' => $shipment->id,
                        'item_name' => $item['item_name'],
                        'description' => $item['description'],
                        'quantity' => $item['quantity'],
                        'weight' => $item['weight'],
                        'volume' => $item['volume'],
                        'declared_value' => $item['declared_value'],
                    ]);
                }
            }

            if ($shipment->trackingEvents()->count() === 0) {
                foreach ($row['events'] as $event) {
                    $loc = $locations[$event['location']];
                    TrackingEvent::create([
                        'shipment_id' => $shipment->id,
                        'user_id' => $operator->id,
                        'location_id' => $loc->id,
                        'event_type' => $event['event_type'],
                        'status' => $event['status'],
                        'description' => $event['desc'],
                        'latitude' => $loc->latitude,
                        'longitude' => $loc->longitude,
                        'event_time' => now()->subHours($event['hours_ago']),
                    ]);
                }
            }

            if ($shipment->exceptions()->count() === 0) {
                foreach ($row['exceptions'] as $ex) {
                    ShipmentException::create([
                        'shipment_id' => $shipment->id,
                        'reported_by' => $operator->id,
                        'exception_type' => $ex['exception_type'],
                        'severity' => $ex['severity'],
                        'status' => $ex['status'],
                        'description' => $ex['desc'],
                        'detected_at' => now()->subHours($ex['hours_ago']),
                        'resolved_at' => $ex['status'] === 'RESOLVED' ? now()->subHours(10) : null,
                    ]);
                }
            }
        }

        // Seed initial sample notification for customer1 and admin if none exist.
        if ($customer1->notifications()->count() === 0) {
            $demoShipment = Shipment::where('shipment_number', 'CT-20261120-DEMO01')->first();
            if ($demoShipment) {
                $customer1->notify(new ShipmentUpdateNotification(
                    title: 'Port Congestion Advisory',
                    message: "Shipment {$demoShipment->shipment_number} experienced a 14-hour delay at PSA Singapore Terminal.",
                    shipmentId: $demoShipment->id,
                    shipmentNumber: $demoShipment->shipment_number,
                    status: $demoShipment->current_status
                ));
            }
        }

        if ($admin->notifications()->count() === 0) {
            $holdShipment = Shipment::where('shipment_number', 'CT-20261124-DEMO03')->first();
            if ($holdShipment) {
                $admin->notify(new ShipmentUpdateNotification(
                    title: 'Open Customs Hold Exception',
                    message: "Shipment {$holdShipment->shipment_number} has an OPEN HIGH-severity CUSTOMS_HOLD exception.",
                    shipmentId: $holdShipment->id,
                    shipmentNumber: $holdShipment->shipment_number,
                    status: $holdShipment->current_status
                ));
            }
        }
    }
}
