<x-app-layout>

    <x-slot name="header">
        <span class="text-slate-900 font-bold">Tracking Map &amp; Weather Forecast</span>
    </x-slot>

    @php
        $mapPoints = collect();
        if ($selectedShipment) {
            if ($selectedShipment->origin && $selectedShipment->origin->latitude !== null && $selectedShipment->origin->longitude !== null) {
                $mapPoints->push([
                    'name' => $selectedShipment->origin->name . ' (' . $selectedShipment->origin->city . ')',
                    'type' => 'Origin',
                    'status' => 'Origin Port / Warehouse',
                    'time' => $selectedShipment->expected_departure_at?->format('d M Y, H:i') ?? 'Scheduled',
                    'latitude' => (float) $selectedShipment->origin->latitude,
                    'longitude' => (float) $selectedShipment->origin->longitude,
                ]);
            }

            foreach ($selectedShipment->trackingEvents->sortBy('event_time') as $ev) {
                $lat = $ev->latitude ?? $ev->location?->latitude;
                $lon = $ev->longitude ?? $ev->location?->longitude;
                if ($lat !== null && $lon !== null) {
                    $mapPoints->push([
                        'name' => $ev->location?->name ? $ev->location->name . ' (' . $ev->location->city . ')' : 'Transit Checkpoint',
                        'type' => 'Checkpoint',
                        'status' => ucfirst(str_replace('_', ' ', $ev->status ?? $ev->event_type)),
                        'time' => $ev->event_time?->format('d M Y, H:i') ?? 'N/A',
                        'latitude' => (float) $lat,
                        'longitude' => (float) $lon,
                    ]);
                }
            }

            if ($selectedShipment->destination && $selectedShipment->destination->latitude !== null && $selectedShipment->destination->longitude !== null) {
                $mapPoints->push([
                    'name' => $selectedShipment->destination->name . ' (' . $selectedShipment->destination->city . ')',
                    'type' => 'Destination',
                    'status' => 'Destination Port / City',
                    'time' => $selectedShipment->estimated_arrival_at?->format('d M Y, H:i') ?? 'Estimated',
                    'latitude' => (float) $selectedShipment->destination->latitude,
                    'longitude' => (float) $selectedShipment->destination->longitude,
                ]);
            }
        }
        $mapPoints = $mapPoints->values();
    @endphp

    <div class="space-y-6">

        {{-- HEADER & SHIPMENT SELECTOR --}}
        <div class="bg-white border border-blue-100 rounded-2xl p-6 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-900 flex items-center gap-2">
                    <span class="text-blue-600">🌍</span> Bumi 3D Pelacakan Real-Time &amp; Prediksi Cuaca
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Putar bumi 3D atau zoom in hingga level kota/pelabuhan untuk memantau rute pengiriman dan cuaca tujuan.
                </p>
            </div>

            @if ($shipments->isNotEmpty())
                <form method="GET" action="{{ route('customer.tracking-map') }}" class="flex items-center gap-3">
                    <select name="shipment_id"
                            onchange="this.form.submit()"
                            class="form-input min-w-[260px]">
                        @foreach ($shipments as $item)
                            <option value="{{ $item->id }}" @selected($selectedShipment?->id === $item->id)>
                                {{ $item->shipment_number }} — {{ $item->origin?->city ?? 'Origin' }} → {{ $item->destination?->city ?? 'Dest' }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>

        @if (!$selectedShipment)
            <div class="bg-white border border-blue-100 rounded-2xl p-12 text-center shadow-sm">
                <p class="text-4xl mb-3">🌍</p>
                <h3 class="text-lg font-bold text-slate-900">No Shipments Available</h3>
                <p class="text-sm text-slate-500 mt-1">Once a shipment is assigned to your account, its 3D globe map and weather forecast will appear here.</p>
            </div>
        @else
            <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

                {{-- LEFT: 3D ROUND GLOBE MAP --}}
                <div class="xl:col-span-7 bg-white border border-blue-100 rounded-2xl p-6 shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                                Peta Bumi 3D — {{ $selectedShipment->shipment_number }}
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 border border-emerald-200 text-emerald-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span> LIVE
                                </span>
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Scroll atau klik + Zoom untuk melihat detail daerah, kota, dan pelabuhan.
                            </p>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" id="zoom-in-btn"
                                    class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
                                + Zoom
                            </button>
                            <button type="button" id="zoom-out-btn"
                                    class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 text-xs font-bold transition">
                                − Zoom
                            </button>
                            <button type="button" id="reset-globe-btn"
                                    class="px-3 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 border border-cyan-200 text-cyan-700 text-xs font-semibold transition">
                                Bumi 3D
                            </button>
                        </div>
                    </div>

                    <div class="flex flex-wrap justify-center gap-5 mb-5 text-xs text-slate-600 font-medium">
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-emerald-500"></span> Origin</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-cyan-500"></span> Checkpoint</span>
                        <span class="flex items-center gap-1.5"><span class="w-3 h-3 rounded-full bg-rose-500"></span> Destination</span>
                    </div>

                    @if ($mapPoints->isNotEmpty())
                        <div class="relative w-full h-[500px] rounded-2xl overflow-hidden border border-blue-200 shadow-inner"
                             style="background: radial-gradient(circle at center, #1E3A8A 0%, #0F2347 55%, #071124 100%);">
                            <div id="circular-tracking-map" class="w-full h-full"></div>
                        </div>
                        <p class="text-center text-xs text-slate-500 mt-4">
                            MapLibre GL 3D Globe + OpenStreetMap Real-Time Tiles · Zoom hingga 18x
                        </p>
                    @else
                        <div class="bg-slate-50 border border-slate-200 rounded-2xl p-12 text-center">
                            <p class="text-sm text-slate-500">No GPS coordinates available for this shipment yet.</p>
                        </div>
                    @endif
                </div>

                {{-- RIGHT: SHIPMENT SUMMARY + WEATHER + 5-DAY FORECAST --}}
                <div class="xl:col-span-5 space-y-6">

                    {{-- SHIPMENT STATUS CARD --}}
                    <div class="bg-white border border-blue-100 rounded-2xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs uppercase tracking-wider text-slate-400 font-semibold">Shipment Status</p>
                                <h4 class="text-xl font-bold text-slate-900 mt-0.5">{{ $selectedShipment->shipment_number }}</h4>
                            </div>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-blue-50 border border-blue-200 text-blue-700 uppercase">
                                {{ str_replace('_', ' ', $selectedShipment->current_status) }}
                            </span>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-sm bg-slate-50 border border-slate-200 rounded-xl p-4">
                            <div>
                                <p class="text-xs text-slate-500">Origin</p>
                                <p class="font-semibold text-slate-900 mt-0.5">{{ $selectedShipment->origin?->city ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Destination</p>
                                <p class="font-semibold text-slate-900 mt-0.5">{{ $selectedShipment->destination?->city ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">Current Position</p>
                                <p class="font-semibold text-blue-600 mt-0.5">{{ $currentLocation['name'] ?? 'Origin' }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500">ETA Status</p>
                                <p class="font-semibold mt-0.5 {{ ($etaEvaluation['is_delayed'] ?? false) ? 'text-amber-600' : 'text-emerald-600' }}">
                                    {{ ($etaEvaluation['is_delayed'] ?? false) ? 'Delayed (' . $etaEvaluation['delay_hours'] . 'h)' : 'On Schedule' }}
                                </p>
                            </div>
                        </div>

                        <a href="{{ route('customer.shipments.show', $selectedShipment) }}"
                           class="block text-center w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition">
                            Open Full Shipment Details
                        </a>
                    </div>

                    {{-- CURRENT WEATHER CARD --}}
                    <div class="bg-white border border-blue-100 rounded-2xl p-6 shadow-sm space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-lg font-bold text-slate-900">Cuaca Saat Ini</h3>
                                <p class="text-xs text-slate-500">
                                    {{ $currentLocation['name'] ?? ($selectedShipment->destination?->city ?? 'Destination') }}
                                    ({{ $weather['provider'] ?? 'Open-Meteo' }})
                                </p>
                            </div>
                            <span class="text-2xl">🌤️</span>
                        </div>

                        @if ($weather && $weather['available'])
                            <div class="grid grid-cols-3 gap-3 bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-100 rounded-xl p-4 text-center">
                                <div>
                                    <p class="text-xs text-slate-500 font-semibold">Kondisi</p>
                                    <p class="text-sm font-bold text-slate-900 mt-1">{{ $weather['condition'] }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 font-semibold">Suhu</p>
                                    <p class="text-lg font-extrabold text-blue-600 mt-0.5">{{ $weather['temperature_c'] }} °C</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500 font-semibold">Angin</p>
                                    <p class="text-sm font-bold text-amber-600 mt-1">{{ $weather['wind_speed_kmh'] ?? 'N/A' }} km/h</p>
                                </div>
                            </div>
                        @else
                            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-sm text-amber-800">
                                {{ $weather['condition'] ?? 'Weather unavailable' }} — {{ $weather['error'] ?? '' }}
                            </div>
                        @endif
                    </div>

                    {{-- 5-DAY WEATHER FORECAST ("PREDIKSI CUACA") --}}
                    <div class="bg-white border border-blue-100 rounded-2xl p-6 shadow-sm space-y-4">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">Prediksi Cuaca (5 Hari)</h3>
                            <p class="text-xs text-slate-500">Prakiraan kondisi cuaca wilayah tujuan pengiriman.</p>
                        </div>

                        @if ($forecast && $forecast['available'] && count($forecast['days']) > 0)
                            <div class="space-y-2.5">
                                @foreach ($forecast['days'] as $day)
                                    <div class="flex items-center justify-between bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-sm">
                                        <div class="flex items-center gap-3">
                                            <span class="text-2xl">{{ $day['icon'] }}</span>
                                            <div>
                                                <p class="font-bold text-slate-900">
                                                    {{ \Carbon\Carbon::parse($day['date'])->format('D, d M') }}
                                                </p>
                                                <p class="text-xs text-slate-500">{{ $day['condition'] }}</p>
                                            </div>
                                        </div>

                                        <div class="text-right">
                                            <p class="font-bold text-blue-700">
                                                {{ $day['temp_min_c'] ?? '-' }}° / {{ $day['temp_max_c'] ?? '-' }}°C
                                            </p>
                                            <p class="text-[11px] text-slate-500">
                                                Hujan: {{ $day['precipitation_prob'] ?? 0 }}% · Angin: {{ $day['wind_speed_max_kmh'] ?? '-' }} km/h
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-500">
                                {{ $forecast['error'] ?? 'Prediksi cuaca belum tersedia untuk koordinat ini.' }}
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        @endif

    </div>

    @if ($selectedShipment && $mapPoints->isNotEmpty())
        <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.0.1/dist/maplibre-gl.css">
        <script src="https://unpkg.com/maplibre-gl@5.0.1/dist/maplibre-gl.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const points = @js($mapPoints);
                const mapEl = document.getElementById('circular-tracking-map');
                if (!points.length || !mapEl || typeof maplibregl === 'undefined') return;

                const first = points[0];
                const map = new maplibregl.Map({
                    container: 'circular-tracking-map',
                    center: [first.longitude, first.latitude],
                    zoom: 1.8,
                    maxZoom: 18,
                    style: {
                        version: 8,
                        projection: { type: 'globe' },
                        sources: {
                            osm: {
                                type: 'raster',
                                tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                                tileSize: 256,
                                attribution: '&copy; OpenStreetMap contributors'
                            }
                        },
                        layers: [
                            { id: 'osm-tiles', type: 'raster', source: 'osm' }
                        ]
                    }
                });

                map.on('style.load', function () {
                    const coords = points.map(pt => [pt.longitude, pt.latitude]);

                    if (coords.length > 1) {
                        map.addSource('route-line', {
                            type: 'geojson',
                            data: {
                                type: 'Feature',
                                geometry: { type: 'LineString', coordinates: coords }
                            }
                        });
                        map.addLayer({
                            id: 'route-line-layer',
                            type: 'line',
                            source: 'route-line',
                            paint: { 'line-color': '#38BDF8', 'line-width': 3.5, 'line-opacity': 0.9 }
                        });
                    }

                    points.forEach(function (pt) {
                        let color = '#06B6D4';
                        if (pt.type === 'Origin') color = '#10B981';
                        if (pt.type === 'Destination') color = '#F43F5E';

                        const el = document.createElement('div');
                        el.style.width = '15px';
                        el.style.height = '15px';
                        el.style.borderRadius = '9999px';
                        el.style.backgroundColor = color;
                        el.style.border = '2.5px solid #FFFFFF';
                        el.style.boxShadow = '0 0 12px rgba(0,0,0,0.45)';
                        el.style.cursor = 'pointer';

                        new maplibregl.Marker({ element: el })
                            .setLngLat([pt.longitude, pt.latitude])
                            .setPopup(new maplibregl.Popup({ offset: 14 }).setHTML(
                                `<div style="color:#0F172A;font-size:12px;min-width:160px;">
                                    <strong>${pt.name}</strong><br>
                                    <span>${pt.type} · ${pt.status}</span><br>
                                    <small>${pt.time}</small>
                                </div>`
                            ))
                            .addTo(map);
                    });
                });

                document.getElementById('zoom-in-btn')?.addEventListener('click', () => map.zoomIn({ duration: 400 }));
                document.getElementById('zoom-out-btn')?.addEventListener('click', () => map.zoomOut({ duration: 400 }));
                document.getElementById('reset-globe-btn')?.addEventListener('click', () => {
                    map.flyTo({ center: [first.longitude, first.latitude], zoom: 1.8, pitch: 0, bearing: 0, duration: 900 });
                });
            });
        </script>
    @endif

</x-app-layout>
