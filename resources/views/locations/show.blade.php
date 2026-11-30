<x-app-layout>

    <x-slot name="header">
        <span class="font-bold text-slate-100">Location Details</span>
    </x-slot>

    <div class="space-y-6 max-w-5xl">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Location Details
                </h2>
                <p class="text-sm text-slate-400 mt-1">
                    View complete location information.
                </p>
            </div>

            @php
                $isAdmin = auth()->user()->role === 'admin';
                $routePrefix = $isAdmin ? 'admin' : 'operator';
            @endphp

            <div class="flex gap-3">

                @if ($isAdmin)
                    <a href="{{ route('admin.locations.edit', $location) }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold">
                        Edit Location
                    </a>
                @endif

                <a href="{{ route($routePrefix . '.locations.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg text-sm">
                    Back
                </a>

            </div>

        </div>

        {{-- LOCATION PROFILE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <div class="flex items-center gap-4">

                    <div class="w-14 h-14 rounded-xl bg-blue-600/20 flex items-center justify-center text-3xl text-blue-400">
                        ⌖
                    </div>

                    <div>
                        <p class="text-xs text-slate-400 uppercase tracking-wider">
                            Location Name
                        </p>

                        <h3 class="text-2xl font-bold text-blue-400 mt-1">
                            {{ $location->name }}
                        </h3>

                        <p class="text-sm text-slate-400 mt-1">
                            {{ $location->city }}, {{ $location->country }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- BASIC INFORMATION --}}
            <div class="p-6">

                <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-5">
                    Basic Information
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-xs text-slate-400">Location Name</p>
                        <p class="text-slate-100 font-medium mt-2">
                            {{ $location->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">City</p>
                        <p class="text-slate-100 font-medium mt-2">
                            {{ $location->city }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Country</p>
                        <p class="text-slate-100 font-medium mt-2">
                            {{ $location->country }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Full Address</p>
                        <p class="text-slate-100 font-medium mt-2">
                            {{ $location->address ?: 'Not provided' }}
                        </p>
                    </div>

                </div>

            </div>

            {{-- GEOGRAPHIC COORDINATES --}}
            <div class="p-6 border-t border-slate-700/60">

                <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-5">
                    Geographic Coordinates
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div class="bg-[#0B1220] border border-slate-700 rounded-lg p-4">
                        <p class="text-xs text-slate-400">Latitude</p>

                        <p class="text-xl font-bold text-blue-400 mt-2">
                            {{ $location->latitude ?? 'Not provided' }}
                        </p>
                    </div>

                    <div class="bg-[#0B1220] border border-slate-700 rounded-lg p-4">
                        <p class="text-xs text-slate-400">Longitude</p>

                        <p class="text-xl font-bold text-blue-400 mt-2">
                            {{ $location->longitude ?? 'Not provided' }}
                        </p>
                    </div>

                </div>

            </div>

        </div>

        {{-- INTERACTIVE LOCATION MAP (3D GLOBE + ZOOM) --}}
        @if($location->latitude !== null && $location->longitude !== null)
            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
                    <div>
                        <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400">
                            Location Map Preview
                        </h4>
                        <p class="text-xs text-slate-400 mt-1">
                            {{ $location->name }} ({{ $location->city }}, {{ $location->country }})
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="loc-zoom-in" class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold">+ Zoom</button>
                        <button type="button" id="loc-zoom-out" class="px-3 py-1.5 rounded-lg bg-slate-700 text-xs font-bold">− Zoom</button>
                        <button type="button" id="loc-globe-reset" class="px-3 py-1.5 rounded-lg bg-cyan-50 border border-cyan-200 text-cyan-700 text-xs font-semibold">Bumi 3D</button>
                    </div>
                </div>
                <div class="w-full rounded-xl overflow-hidden border border-blue-200"
                     style="height: 380px; background: radial-gradient(circle at center, #1E3A8A 0%, #0F2347 55%, #071124 100%);">
                    <div id="location-detail-map" style="width: 100%; height: 380px;"></div>
                </div>
            </div>

            <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.0.1/dist/maplibre-gl.css">
            <script src="https://unpkg.com/maplibre-gl@5.0.1/dist/maplibre-gl.js"></script>
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    if (typeof maplibregl === 'undefined') return;
                    const lat = {{ (float) $location->latitude }};
                    const lon = {{ (float) $location->longitude }};

                    const map = new maplibregl.Map({
                        container: 'location-detail-map',
                        center: [lon, lat],
                        zoom: 11,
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
                            layers: [{ id: 'osm-tiles', type: 'raster', source: 'osm' }]
                        }
                    });

                    const el = document.createElement('div');
                    el.style.width = '16px';
                    el.style.height = '16px';
                    el.style.borderRadius = '9999px';
                    el.style.backgroundColor = '#2563EB';
                    el.style.border = '3px solid #FFFFFF';
                    el.style.boxShadow = '0 0 12px rgba(0,0,0,0.45)';

                    new maplibregl.Marker({ element: el })
                        .setLngLat([lon, lat])
                        .setPopup(new maplibregl.Popup({ offset: 14 }).setHTML(
                            `<div style="color:#0F172A;font-size:12px;">
                                <strong>{{ addslashes($location->name) }}</strong><br>
                                <span>{{ addslashes($location->city) }}, {{ addslashes($location->country) }}</span>
                            </div>`
                        ))
                        .addTo(map);

                    document.getElementById('loc-zoom-in')?.addEventListener('click', () => map.zoomIn({ duration: 400 }));
                    document.getElementById('loc-zoom-out')?.addEventListener('click', () => map.zoomOut({ duration: 400 }));
                    document.getElementById('loc-globe-reset')?.addEventListener('click', () => {
                        map.flyTo({ center: [lon, lat], zoom: 1.8, pitch: 0, bearing: 0, duration: 800 });
                    });
                });
            </script>
        @endif

        {{-- SHIPMENT STATISTICS --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Origin Shipments
                </p>

                <h3 class="text-3xl font-bold text-blue-400 mt-3">
                    {{ $location->origin_shipments_count }}
                </h3>

                <p class="text-xs text-slate-500 mt-2">
                    Shipments departing from this location.
                </p>

            </div>

            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Destination Shipments
                </p>

                <h3 class="text-3xl font-bold text-emerald-400 mt-3">
                    {{ $location->destination_shipments_count }}
                </h3>

                <p class="text-xs text-slate-500 mt-2">
                    Shipments arriving at this location.
                </p>

            </div>

        </div>

        {{-- TIMESTAMPS --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-5">
                Record Information
            </h4>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-xs text-slate-400">Created At</p>
                    <p class="text-sm text-slate-100 mt-2">
                        {{ $location->created_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Last Updated</p>
                    <p class="text-sm text-slate-100 mt-2">
                        {{ $location->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
