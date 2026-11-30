<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Delay Threshold Configuration
    |--------------------------------------------------------------------------
    |
    | Configurable delay threshold in hours. If your UAS group scenario
    | specifies a particular threshold (e.g. 12, 18, or 24 hours), set
    | CARGOTRACE_DELAY_THRESHOLD_HOURS in .env. Default is 0 (any arrival
    | estimate later than expected arrival is flagged as exceeding threshold).
    |
    */
    'delay_threshold_hours' => (float) env('CARGOTRACE_DELAY_THRESHOLD_HOURS', 0),

    /*
    |--------------------------------------------------------------------------
    | Shipment Lifecycle Statuses & Allowed Transitions
    |--------------------------------------------------------------------------
    |
    | Required sequence: CREATED -> BOOKED -> PICKED_UP -> IN_TRANSIT -> DELIVERED.
    | DELIVERED is a terminal status.
    |
    */
    'shipment_statuses' => [
        'created' => 'Created',
        'booked' => 'Booked',
        'picked_up' => 'Picked Up',
        'in_transit' => 'In Transit',
        'delivered' => 'Delivered',
    ],

    'shipment_transitions' => [
        'created' => ['booked'],
        'booked' => ['picked_up'],
        'picked_up' => ['in_transit'],
        'in_transit' => ['delivered'],
        'delivered' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tracking Event Types
    |--------------------------------------------------------------------------
    */
    'tracking_event_types' => [
        'shipment_created' => 'Shipment Created',
        'booking_confirmed' => 'Booking Confirmed',
        'picked_up' => 'Picked Up',
        'arrived_at_facility' => 'Arrived at Facility',
        'departed_from_facility' => 'Departed from Facility',
        'in_transit' => 'In Transit',
        'customs_clearance' => 'Customs Clearance',
        'out_for_delivery' => 'Out for Delivery',
        'delivered' => 'Delivered',
        'delay_reported' => 'Delay Reported',
    ],

    /*
    |--------------------------------------------------------------------------
    | Delay Severity Bands (in hours)
    |--------------------------------------------------------------------------
    |
    | 0 - 6 hours: LOW
    | > 6 - 24 hours: MEDIUM
    | > 24 hours: HIGH
    |
    */
    'delay_severities' => [
        'low' => 'LOW',
        'medium' => 'MEDIUM',
        'high' => 'HIGH',
    ],

    /*
    |--------------------------------------------------------------------------
    | Exception Types, Severities & Status Transitions
    |--------------------------------------------------------------------------
    */
    'exception_types' => [
        'CUSTOMS_HOLD' => 'Customs Hold',
        'WEATHER_DELAY' => 'Weather Delay',
        'PORT_CONGESTION' => 'Port Congestion',
        'DAMAGED' => 'Damaged',
        'MISROUTED' => 'Misrouted',
        'DOCUMENTATION_ISSUE' => 'Documentation Issue',
    ],

    'exception_severities' => [
        'low' => 'Low',
        'medium' => 'Medium',
        'high' => 'High',
        'critical' => 'Critical',
    ],

    'exception_statuses' => [
        'OPEN' => 'Open',
        'INVESTIGATING' => 'Investigating',
        'RESOLVED' => 'Resolved',
    ],

    'exception_transitions' => [
        'OPEN' => ['INVESTIGATING', 'RESOLVED'],
        'INVESTIGATING' => ['RESOLVED'],
        'RESOLVED' => [],
    ],

    /*
    |--------------------------------------------------------------------------
    | External APIs (Weather & Geocoding)
    |--------------------------------------------------------------------------
    */
    'external' => [
        'timeout_seconds' => (int) env('EXTERNAL_API_TIMEOUT', 5),
        'weather_provider' => env('WEATHER_PROVIDER', 'open_meteo'),
        'open_meteo_url' => env('OPEN_METEO_URL', 'https://api.open-meteo.com/v1/forecast'),
        'openweather_url' => env('OPENWEATHER_URL', 'https://api.openweathermap.org/data/2.5/weather'),
        'openweather_api_key' => env('OPENWEATHER_API_KEY'),
        'nominatim_url' => env('NOMINATIM_URL', 'https://nominatim.openstreetmap.org/search'),
        'nominatim_user_agent' => env('NOMINATIM_USER_AGENT', 'CargoTrace-UAS-StudentApp/1.0'),
    ],
];
