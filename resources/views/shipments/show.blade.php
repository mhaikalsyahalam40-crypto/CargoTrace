<x-app-layout>

    <x-slot name="header">
        <span class="text-slate-100 font-bold">Shipment Details</span>
    </x-slot>

    @php
        $prefix = match (Auth::user()->role) {
            'admin' => 'admin',
            'logistics_operator' => 'operator',
            'customer' => 'customer',
        };

        $statusColors = [
            'created' => 'bg-slate-500/20 text-slate-300',
            'booked' => 'bg-indigo-500/20 text-indigo-300',
            'picked_up' => 'bg-sky-500/20 text-sky-300',
            'in_transit' => 'bg-blue-500/20 text-blue-300',
            'delivered' => 'bg-emerald-500/20 text-emerald-300',
        ];

        $delaySeverityColors = [
            'low' => 'bg-amber-500/20 text-amber-300 border-amber-500/40',
            'medium' => 'bg-orange-500/20 text-orange-300 border-orange-500/40',
            'high' => 'bg-red-500/20 text-red-300 border-red-500/40',
        ];

        $currentStatus = $shipment->current_status;

        // Prepare Leaflet map points: Origin -> Chronological Tracking Points -> Destination
        $mapPoints = collect();

        if ($shipment->origin?->latitude !== null && $shipment->origin?->longitude !== null) {
            $mapPoints->push([
                'name' => $shipment->origin->name . ' (' . $shipment->origin->city . ')',
                'type' => 'Origin',
                'latitude' => (float) $shipment->origin->latitude,
                'longitude' => (float) $shipment->origin->longitude,
                'status' => 'Origin Hub',
                'time' => $shipment->expected_departure_at?->format('d M Y H:i') ?? 'Scheduled origin',
            ]);
        }

        foreach ($trackingEvents as $event) {
            $latitude = $event->latitude ?? $event->location?->latitude;
            $longitude = $event->longitude ?? $event->location?->longitude;

            if ($latitude !== null && $longitude !== null) {
                $mapPoints->push([
                    'name' => $event->location?->name ?? 'Tracking Checkpoint',
                    'type' => 'Tracking Event',
                    'latitude' => (float) $latitude,
                    'longitude' => (float) $longitude,
                    'status' => strtoupper($event->status ?? $event->event_type),
                    'time' => $event->event_time?->format('d M Y H:i') ?? 'N/A',
                ]);
            }
        }

        if ($shipment->destination?->latitude !== null && $shipment->destination?->longitude !== null) {
            $mapPoints->push([
                'name' => $shipment->destination->name . ' (' . $shipment->destination->city . ')',
                'type' => 'Destination',
                'latitude' => (float) $shipment->destination->latitude,
                'longitude' => (float) $shipment->destination->longitude,
                'status' => 'Destination Hub',
                'time' => ($shipment->estimated_arrival_at ?? $shipment->expected_arrival_at)?->format('d M Y H:i') ?? 'Scheduled destination',
            ]);
        }

        $mapPoints = $mapPoints->values();
    @endphp

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-100">Shipment Details</h2>
                <p class="text-blue-400 mt-1 font-semibold">{{ $shipment->shipment_number }}</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route($prefix . '.shipments.index') }}"
                   class="px-5 py-3 rounded-lg bg-slate-700 hover:bg-slate-600 text-white text-sm">
                    Back
                </a>

                @if (Auth::user()->role !== 'customer')
                    <a href="{{ route($prefix . '.shipments.edit', $shipment) }}"
                       class="px-5 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold">
                        Edit Shipment
                    </a>
                    <a href="{{ route($prefix . '.tracking-events.create', ['shipment_id' => $shipment->id]) }}"
                       class="px-5 py-3 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                        + Add Tracking Event
                    </a>
                    <a href="{{ route($prefix . '.shipment-exceptions.create', ['shipment_id' => $shipment->id]) }}"
                       class="px-5 py-3 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">
                        + Report Exception
                    </a>
                @endif
            </div>
        </div>

        {{-- GENERAL INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">
            <h3 class="text-lg font-bold text-slate-100 mb-5">General Information</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ([
                    'Shipment Number' => $shipment->shipment_number,
                    'Customer' => $shipment->customer?->name ?? 'N/A',
                    'Cargo Type' => $shipment->cargo_type,
                    'Carrier' => $shipment->carrier?->name ?? 'Not Assigned',
                    'Weight' => $shipment->weight ? $shipment->weight . ' kg' : 'N/A',
                    'Volume' => $shipment->volume ? $shipment->volume . ' m³' : 'N/A',
                    'Origin' => ($shipment->origin?->name ?? 'N/A') . ($shipment->origin?->city ? ' — ' . $shipment->origin->city : ''),
                    'Destination' => ($shipment->destination?->name ?? 'N/A') . ($shipment->destination?->city ? ' — ' . $shipment->destination->city : ''),
                    'Current Location (Latest Event)' => $currentLocation['name'] . ($currentLocation['city'] ? ', ' . $currentLocation['city'] : ''),
                    'Expected Departure' => $shipment->expected_departure_at?->format('d M Y H:i') ?? 'Not Scheduled',
                    'Expected Arrival' => $shipment->expected_arrival_at?->format('d M Y H:i') ?? 'Not Scheduled',
                    'Estimated Arrival (ETA)' => ($shipment->estimated_arrival_at ?? $shipment->expected_arrival_at)?->format('d M Y H:i') ?? 'Not Scheduled',
                ] as $label => $value)
                    <div class="border-b border-slate-700 pb-3">
                        <p class="text-xs text-slate-400 mb-1">{{ $label }}</p>
                        <p class="text-slate-200 font-medium">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap items-center gap-4">
                <div>
                    <p class="text-xs text-slate-400 mb-1.5">Current Lifecycle Status</p>
                    <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$currentStatus] ?? 'bg-slate-500/20 text-slate-300' }}">
                        {{ strtoupper($currentStatus) }}
                    </span>
                </div>

                @if ($shipment->delivered_at)
                    <div>
                        <p class="text-xs text-slate-400 mb-1.5">Delivered Timestamp</p>
                        <span class="inline-block px-4 py-2 rounded-full text-sm font-semibold bg-emerald-500/15 text-emerald-300">
                            {{ $shipment->delivered_at->format('d M Y H:i') }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        {{-- ETA, DELAY CALCULATION & EXTERNAL WEATHER ADVISORY --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- DETERMINISTIC ETA & DELAY PANEL --}}
            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-100">Deterministic ETA &amp; Delay Analysis</h3>
                    @if ($etaEvaluation['is_delayed'])
                        <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $delaySeverityColors[$etaEvaluation['delay_severity']] ?? 'bg-amber-500/20 text-amber-300' }}">
                            DELAYED — {{ strtoupper($etaEvaluation['delay_severity']) }}
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/20 text-emerald-300">
                            ON SCHEDULE
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div class="bg-[#0B1220] border border-slate-700 rounded-lg p-3.5">
                        <p class="text-xs text-slate-400">Delay Duration</p>
                        <p class="text-lg font-bold text-slate-100 mt-1">
                            {{ $etaEvaluation['delay_hours'] }} hours ({{ $etaEvaluation['delay_minutes'] }} min)
                        </p>
                    </div>
                    <div class="bg-[#0B1220] border border-slate-700 rounded-lg p-3.5">
                        <p class="text-xs text-slate-400">Configured Threshold</p>
                        <p class="text-lg font-bold text-blue-300 mt-1">
                            {{ $etaEvaluation['threshold_hours'] }} hours
                            <span class="text-xs font-normal text-slate-400">
                                ({{ $etaEvaluation['exceeds_threshold'] ? 'Exceeded' : 'Within Limit' }})
                            </span>
                        </p>
                    </div>
                </div>

                <div class="bg-[#0B1220] border border-slate-700 rounded-lg p-4 text-xs space-y-1.5">
                    <p class="text-slate-400 uppercase tracking-wider font-semibold">Calculation Details</p>
                    <p class="text-slate-200">{{ $etaEvaluation['reason'] }}</p>
                    <p class="text-slate-400 font-mono">Formula: {{ $etaEvaluation['formula'] }}</p>
                </div>
            </div>

            {{-- EXTERNAL WEATHER API ADVISORY --}}
            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div>
                        <h3 class="text-lg font-bold text-slate-100">Route / Destination Weather</h3>
                        <p class="text-xs text-slate-400 mt-0.5">External API observation ({{ $weather['provider'] }})</p>
                    </div>
                    <button type="button"
                            id="refresh-weather-btn"
                            data-url="{{ route($prefix . '.shipments.weather', $shipment) }}"
                            class="bg-slate-700 hover:bg-slate-600 text-white px-3 py-2 rounded-lg text-xs font-semibold">
                        Refresh Weather
                    </button>
                </div>

                <div id="weather-card-body" class="bg-[#0B1220] border border-slate-700 rounded-lg p-4">
                    @if ($weather['available'])
                        <div class="grid grid-cols-3 gap-4 text-sm">
                            <div>
                                <p class="text-xs text-slate-400">Condition</p>
                                <p class="text-slate-100 font-semibold mt-1">{{ $weather['condition'] }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Temperature</p>
                                <p class="text-blue-300 font-semibold mt-1">{{ $weather['temperature_c'] }} °C</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-400">Wind Speed</p>
                                <p class="text-slate-100 font-semibold mt-1">{{ $weather['wind_speed_kmh'] ?? 'N/A' }} km/h</p>
                            </div>
                        </div>
                    @else
                        <p class="text-sm text-amber-300">
                            {{ $weather['condition'] }} — {{ $weather['error'] }}
                        </p>
                    @endif
                </div>

                <p class="text-xs text-slate-400 italic">
                    Disclaimer: {{ $weather['disclaimer'] }}
                </p>

                @if (!empty($forecast['available']) && !empty($forecast['days']))
                    <div class="pt-3 border-t border-blue-500/20">
                        <p class="text-xs font-semibold uppercase tracking-wider text-blue-300 mb-2.5">
                            Prediksi Cuaca (5 Hari Ke Depan)
                        </p>
                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-2">
                            @foreach ($forecast['days'] as $day)
                                <div class="bg-[#0B1220] border border-blue-500/25 rounded-lg p-2.5 text-center">
                                    <p class="text-[11px] text-slate-400">{{ \Carbon\Carbon::parse($day['date'])->format('D d/m') }}</p>
                                    <p class="text-xl my-1">{{ $day['icon'] }}</p>
                                    <p class="text-xs font-bold text-blue-300">{{ $day['temp_min_c'] ?? '-' }}° / {{ $day['temp_max_c'] ?? '-' }}°</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">💧 {{ $day['precipitation_prob'] ?? 0 }}%</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- CARGO ITEMS --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">
            <div class="p-5 border-b border-slate-700/60">
                <h3 class="text-lg font-bold text-slate-100">Cargo Items ({{ $shipment->items->count() }})</h3>
            </div>
            @if ($shipment->items->isEmpty())
                <div class="p-6 text-sm text-slate-400">No itemized cargo manifest recorded for this shipment.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-[#1E293B] text-slate-400 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-3">Item Name</th>
                                <th class="px-5 py-3">Description</th>
                                <th class="px-5 py-3">Quantity</th>
                                <th class="px-5 py-3">Weight (kg)</th>
                                <th class="px-5 py-3">Declared Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700/60 text-slate-300">
                            @foreach ($shipment->items as $item)
                                <tr>
                                    <td class="px-5 py-3 font-medium text-slate-100">{{ $item->item_name }}</td>
                                    <td class="px-5 py-3">{{ $item->description ?? '-' }}</td>
                                    <td class="px-5 py-3">{{ $item->quantity }}</td>
                                    <td class="px-5 py-3">{{ $item->weight ?? '-' }}</td>
                                    <td class="px-5 py-3">{{ $item->declared_value ? '$' . number_format($item->declared_value, 2) : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- SHIPMENT EXCEPTIONS --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">
            <div class="p-5 border-b border-slate-700/60 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-100">Shipment Exceptions ({{ $shipment->exceptions->count() }})</h3>
                    <p class="text-xs text-slate-400 mt-1">Operational incidents and resolution status.</p>
                </div>
                @if (Auth::user()->role !== 'customer')
                    <a href="{{ route($prefix . '.shipment-exceptions.create', ['shipment_id' => $shipment->id]) }}"
                       class="text-xs bg-amber-600 hover:bg-amber-700 text-white px-3 py-2 rounded-lg font-semibold">
                        + Report Exception
                    </a>
                @endif
            </div>

            @if ($shipment->exceptions->isEmpty())
                <div class="p-6 text-sm text-emerald-300">No exceptions reported for this shipment.</div>
            @else
                <div class="divide-y divide-slate-700/60">
                    @foreach ($shipment->exceptions as $exception)
                        <div class="p-5 flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-bold text-red-300">
                                        {{ $exception->exception_type }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs bg-amber-500/20 text-amber-300">
                                        Severity: {{ strtoupper($exception->severity) }}
                                    </span>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs {{ $exception->status === 'RESOLVED' ? 'bg-emerald-500/20 text-emerald-300' : 'bg-red-500/20 text-red-300' }}">
                                        {{ strtoupper($exception->status) }}
                                    </span>
                                </div>
                                <p class="text-sm text-slate-300">{{ $exception->description }}</p>
                                <p class="text-xs text-slate-400">
                                    Detected: {{ $exception->detected_at?->format('d M Y H:i') ?? '-' }}
                                    @if ($exception->resolved_at)
                                        · Resolved: {{ $exception->resolved_at->format('d M Y H:i') }}
                                    @endif
                                </p>
                            </div>

                            @if (Auth::user()->role !== 'customer')
                                <a href="{{ route($prefix . '.shipment-exceptions.edit', $exception) }}"
                                   class="text-xs text-amber-400 hover:text-amber-300 font-semibold shrink-0">
                                    Manage Exception →
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- INTERACTIVE SHIPMENT MAP (LEAFLET + OPENSTREETMAP) --}}
        <div class="bg-[#172554] border border-blue-500/25 rounded-xl p-6">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                <div>
                    <h3 class="text-lg font-bold text-slate-100">Shipment Route Map</h3>
                    <p class="text-sm text-slate-400 mt-1">Origin, chronological tracking checkpoints, and destination.</p>
                </div>
                @if ($mapPoints->isNotEmpty())
                    <button type="button" id="toggle-round-map-btn"
                            class="px-3.5 py-2 rounded-lg bg-blue-600/25 hover:bg-blue-600/40 border border-blue-400/30 text-blue-200 text-xs font-semibold transition">
                        Tampilan: Peta Bulat
                    </button>
                @endif
            </div>

            <div class="flex flex-wrap gap-5 mb-5 text-sm text-slate-300">
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Origin</div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-blue-500"></span> Tracking Events</div>
                <div class="flex items-center gap-2"><span class="w-3 h-3 rounded-full bg-red-500"></span> Destination</div>
            </div>

            @if ($mapPoints->isNotEmpty())
                <div id="shipment-map-wrapper" class="mx-auto w-full max-w-[460px] aspect-square rounded-full overflow-hidden border-4 border-blue-500/40 shadow-[0_0_45px_rgba(37,99,235,0.3)] transition-all duration-300">
                    <div id="shipment-map" class="w-full h-full" style="z-index: 1;"></div>
                </div>
                <p class="text-xs text-slate-400 mt-3 text-center">
                    Map tiles provided by OpenStreetMap contributors under ODbL usage guidelines.
                </p>
            @else
                <div class="bg-[#0B1220] border border-slate-700 rounded-xl p-12 text-center">
                    <div class="text-4xl mb-3">⌖</div>
                    <h4 class="text-slate-200 font-semibold">No Map Coordinates Available</h4>
                    <p class="text-sm text-slate-400 mt-2">Add location or tracking event coordinates to display the route.</p>
                </div>
            @endif
        </div>

        {{-- CHRONOLOGICAL TIMELINE (DISTINGUISHING NORMAL EVENTS VS EXCEPTIONS) --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">
            <div class="flex flex-col md:flex-row justify-between gap-3 mb-8">
                <div>
                    <h3 class="text-lg font-bold text-slate-100">Chronological Tracking &amp; Incident Timeline</h3>
                    <p class="text-sm text-slate-400 mt-1">Ordered chronologically from earliest event to latest activity.</p>
                </div>

                @if (Auth::user()->role !== 'customer')
                    <a href="{{ route($prefix . '.tracking-events.create', ['shipment_id' => $shipment->id]) }}"
                       class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                        + Add Tracking Event
                    </a>
                @endif
            </div>

            @forelse ($timelineEntries as $entry)
                @php
                    $isException = $entry['kind'] === 'exception';
                    $model = $entry['model'];
                @endphp

                <div class="relative pl-10 pb-8 last:pb-0">
                    @if (!$loop->last)
                        <div class="absolute left-[11px] top-7 bottom-0 w-0.5 {{ $isException ? 'bg-red-500/40' : 'bg-blue-500/40' }}"></div>
                    @endif

                    <div class="absolute left-0 top-1 w-6 h-6 rounded-full flex items-center justify-center {{ $isException ? 'bg-red-600 ring-4 ring-red-500/20' : ($loop->last ? 'bg-emerald-600 ring-4 ring-emerald-500/20' : 'bg-blue-600') }}">
                        <span class="text-[10px] font-bold text-white">{{ $isException ? '!' : '✓' }}</span>
                    </div>

                    <div class="rounded-xl p-5 border {{ $isException ? 'bg-red-950/30 border-red-700/60' : 'bg-[#0B1220] border-slate-700/60' }}">
                        @if ($isException)
                            <div class="flex flex-col md:flex-row md:justify-between gap-3">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-red-400">Exception Incident</span>
                                    <h4 class="text-base font-bold text-red-200 mt-0.5">{{ $model->exception_type }}</h4>
                                    <p class="text-xs text-slate-400 mt-1">{{ $model->detected_at?->format('d F Y, H:i:s') }}</p>
                                </div>
                                <div class="flex items-center gap-2 self-start">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-300">
                                        {{ strtoupper($model->severity) }}
                                    </span>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-500/20 text-red-300">
                                        {{ strtoupper($model->status) }}
                                    </span>
                                </div>
                            </div>
                            <p class="text-sm text-slate-200 mt-3">{{ $model->description }}</p>
                            <p class="text-xs text-slate-400 mt-3 pt-3 border-t border-red-800/40">
                                Reported by: {{ $model->reporter?->name ?? 'System' }}
                            </p>
                        @else
                            <div class="flex flex-col md:flex-row md:justify-between gap-3">
                                <div>
                                    <span class="text-[11px] font-bold uppercase tracking-wider text-blue-400">Tracking Event</span>
                                    <h4 class="text-base font-bold text-slate-100 mt-0.5">
                                        {{ ucfirst(str_replace('_', ' ', $model->event_type)) }}
                                    </h4>
                                    <p class="text-xs text-slate-400 mt-1">
                                        {{ $model->event_time?->format('d F Y, H:i:s') ?? 'Time unavailable' }}
                                    </p>
                                </div>

                                @if ($model->status)
                                    <span class="inline-block self-start px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$model->status] ?? 'bg-slate-500/20 text-slate-300' }}">
                                        {{ strtoupper($model->status) }}
                                    </span>
                                @endif
                            </div>

                            <div class="mt-3 text-sm text-slate-200">
                                <span class="text-blue-400 mr-1">⌖</span>
                                {{ $model->location?->name ?? 'Location not provided' }}
                                @if ($model->location?->city)
                                    , {{ $model->location->city }}
                                @endif
                            </div>

                            @if ($model->description)
                                <p class="text-sm text-slate-300 mt-3">{{ $model->description }}</p>
                            @endif

                            <div class="mt-3 pt-3 border-t border-slate-700/60 flex items-center justify-between text-xs text-slate-400">
                                <span>Recorded by: <span class="text-slate-200">{{ $model->user?->name ?? 'System' }}</span></span>

                                @if (Auth::user()->role !== 'customer')
                                    <a href="{{ route($prefix . '.tracking-events.show', $model) }}" class="text-blue-400 hover:text-blue-300">
                                        View Event →
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <div class="text-4xl text-slate-600 mb-4">⇄</div>
                    <h4 class="text-slate-200 font-semibold">No Tracking Events Yet</h4>
                    <p class="text-sm text-slate-400 mt-2">Tracking activities will appear here when recorded.</p>
                </div>
            @endforelse
        </div>

    </div>

    {{-- WEATHER FETCH API REFRESH --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const btn = document.getElementById('refresh-weather-btn');
            const body = document.getElementById('weather-card-body');
            if (!btn || !body) return;

            btn.addEventListener('click', async function () {
                btn.disabled = true;
                btn.textContent = 'Refreshing...';

                try {
                    const res = await fetch(btn.dataset.url, { headers: { 'Accept': 'application/json' } });
                    const data = await res.json();
                    const w = data.weather || {};

                    if (w.available) {
                        body.innerHTML = `
                            <div class="grid grid-cols-3 gap-4 text-sm">
                                <div>
                                    <p class="text-xs text-slate-400">Condition</p>
                                    <p class="text-slate-100 font-semibold mt-1">${w.condition}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Temperature</p>
                                    <p class="text-blue-300 font-semibold mt-1">${w.temperature_c} °C</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-400">Wind Speed</p>
                                    <p class="text-slate-100 font-semibold mt-1">${w.wind_speed_kmh ?? 'N/A'} km/h</p>
                                </div>
                            </div>`;
                    } else {
                        body.innerHTML = `<p class="text-sm text-amber-300">${w.condition || 'Unavailable'} — ${w.error || ''}</p>`;
                    }
                } catch (e) {
                    body.innerHTML = `<p class="text-sm text-red-400">Failed to refresh weather data.</p>`;
                } finally {
                    btn.disabled = false;
                    btn.textContent = 'Refresh Weather';
                }
            });
        });
    </script>

    {{-- LEAFLET MAP JAVASCRIPT --}}
    @if ($mapPoints->isNotEmpty())
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const points = @js($mapPoints);
                const mapElement = document.getElementById('shipment-map');
                if (!points.length || !mapElement || typeof L === 'undefined') return;

                const map = L.map('shipment-map');
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
                    maxZoom: 19
                }).addTo(map);

                const coordinates = [];
                function escapeHtml(value) {
                    return String(value ?? 'N/A')
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;')
                        .replace(/"/g, '&quot;')
                        .replace(/'/g, '&#039;');
                }

                points.forEach(function (point, index) {
                    const position = [point.latitude, point.longitude];
                    coordinates.push(position);

                    let markerColor = '#3B82F6';
                    if (point.type === 'Origin') markerColor = '#10B981';
                    if (point.type === 'Destination') markerColor = '#EF4444';

                    const marker = L.circleMarker(position, {
                        radius: 9,
                        color: '#FFFFFF',
                        weight: 2,
                        fillColor: markerColor,
                        fillOpacity: 1
                    }).addTo(map);

                    marker.bindPopup(`
                        <div style="min-width:190px;font-size:12px;">
                            <strong>${escapeHtml(point.name)}</strong>
                            <hr style="margin:4px 0;">
                            <div><strong>Type:</strong> ${escapeHtml(point.type)}</div>
                            <div><strong>Status:</strong> ${escapeHtml(point.status)}</div>
                            <div><strong>Timestamp:</strong> ${escapeHtml(point.time)}</div>
                            <div><strong>Stop:</strong> #${index + 1}</div>
                        </div>
                    `);
                });

                if (coordinates.length > 1) {
                    const route = L.polyline(coordinates, {
                        color: '#3B82F6',
                        weight: 4,
                        opacity: 0.85
                    }).addTo(map);
                    map.fitBounds(route.getBounds(), { padding: [40, 40] });
                } else {
                    map.setView(coordinates[0], 11);
                }

                const wrapper = document.getElementById('shipment-map-wrapper');
                const toggleBtn = document.getElementById('toggle-round-map-btn');
                let roundMode = true;
                toggleBtn?.addEventListener('click', function () {
                    roundMode = !roundMode;
                    if (roundMode) {
                        wrapper.classList.add('max-w-[460px]', 'aspect-square', 'rounded-full', 'border-4');
                        wrapper.classList.remove('h-[450px]', 'rounded-xl', 'border');
                        toggleBtn.textContent = 'Tampilan: Peta Bulat';
                    } else {
                        wrapper.classList.remove('max-w-[460px]', 'aspect-square', 'rounded-full', 'border-4');
                        wrapper.classList.add('h-[450px]', 'rounded-xl', 'border');
                        toggleBtn.textContent = 'Tampilan: Peta Penuh';
                    }
                    setTimeout(() => map.invalidateSize(), 320);
                });
            });
        </script>
    @endif

</x-app-layout>
