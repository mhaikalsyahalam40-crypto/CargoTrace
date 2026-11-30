@props([
    'mapRoutes',
    'weatherLocationName' => 'Destination',
    'focusShipmentNumber' => null,
    'weather' => null,
    'forecast' => null,
    'mapId' => 'dashboard-circular-map',
])

<div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

    {{-- LEFT: 3D ROUND EARTH GLOBE & REAL-TIME ZOOMABLE MAP --}}
    <div class="xl:col-span-7 bg-white border border-blue-100 rounded-2xl p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <span class="text-blue-600">🌍</span> Bumi 3D &amp; Peta Rute Real-Time
                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 border border-emerald-200 text-emerald-700">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span> LIVE
                    </span>
                </h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    Putar bola bumi 3D atau klik + Zoom untuk melihat detail pelabuhan &amp; wilayah.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <button type="button" id="{{ $mapId }}-zoom-in"
                        class="px-3 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition shadow-sm">
                    + Zoom
                </button>
                <button type="button" id="{{ $mapId }}-zoom-out"
                        class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 border border-slate-300 text-slate-700 text-xs font-bold transition">
                    − Zoom
                </button>
                <button type="button" id="{{ $mapId }}-reset"
                        class="px-3 py-1.5 rounded-lg bg-cyan-50 hover:bg-cyan-100 border border-cyan-200 text-cyan-700 text-xs font-semibold transition">
                    Bumi 3D
                </button>
            </div>
        </div>

        <div class="flex flex-wrap justify-center gap-5 mb-4 text-xs text-slate-600 font-medium">
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Origin</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-cyan-500"></span> Checkpoint</span>
            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span> Destination</span>
            <span class="flex items-center gap-1.5 text-slate-700 font-semibold">🚢 Ship &bull; ✈️ Plane &bull; 🚛 Truck</span>
        </div>

        @if ($mapRoutes->isNotEmpty())
            <div class="relative w-full h-[430px] rounded-2xl overflow-hidden border border-blue-200 shadow-inner"
                 style="background: radial-gradient(circle at center, #1E3A8A 0%, #0F2347 55%, #071124 100%);">
                <div style="position:absolute;top:12px;left:12px;z-index:10;display:flex;gap:6px;background:rgba(255,255,255,0.94);padding:4px 6px;border-radius:10px;border:1px solid #BFDBFE;box-shadow:0 4px 12px rgba(15,23,42,0.12);">
                    <input type="text" id="{{ $mapId }}-search" placeholder="Track country / city..." style="border:none;outline:none;background:transparent;font-size:12px;color:#0F172A;padding:3px 6px;width:150px;">
                    <button type="button" id="{{ $mapId }}-search-btn" style="background:#2563EB;color:#FFF;border:none;border-radius:7px;padding:4px 10px;font-size:11px;font-weight:700;cursor:pointer;">Track</button>
                </div>
                <div id="{{ $mapId }}" class="w-full h-full"></div>
            </div>
            <p class="text-center text-[11px] text-slate-500 mt-3">
                3D Globe Projection (MapLibre GL) + OpenStreetMap Real-Time Tiles · {{ $mapRoutes->count() }} rute aktif
            </p>
        @else
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-10 text-center text-sm text-slate-500">
                Belum ada koordinat rute pengiriman yang tersedia.
            </div>
        @endif
    </div>

    {{-- RIGHT: CUACA SAAT INI & PREDIKSI 5 HARI --}}
    <div class="xl:col-span-5 bg-white border border-blue-100 rounded-2xl p-6 shadow-sm space-y-5">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Cuaca &amp; Prediksi Wilayah</h3>
                <p class="text-xs text-slate-500 mt-0.5">
                    {{ $weatherLocationName }}
                    @if ($focusShipmentNumber)
                        · <span class="text-blue-600 font-semibold">{{ $focusShipmentNumber }}</span>
                    @endif
                </p>
            </div>
            <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 border border-amber-200 text-amber-700">
                Open-Meteo Live
            </span>
        </div>

        @if ($weather && $weather['available'])
            <div class="grid grid-cols-3 gap-3 bg-gradient-to-br from-blue-50 to-cyan-50 border border-blue-100 rounded-xl p-4 text-center">
                <div>
                    <p class="text-[11px] text-slate-500 uppercase font-semibold">Kondisi</p>
                    <p class="text-sm font-bold text-slate-900 mt-1">{{ $weather['condition'] }}</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500 uppercase font-semibold">Suhu</p>
                    <p class="text-lg font-extrabold text-blue-600 mt-0.5">{{ $weather['temperature_c'] }} °C</p>
                </div>
                <div>
                    <p class="text-[11px] text-slate-500 uppercase font-semibold">Angin</p>
                    <p class="text-sm font-bold text-amber-600 mt-1">{{ $weather['wind_speed_kmh'] ?? 'N/A' }} km/h</p>
                </div>
            </div>
        @else
            <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-800">
                {{ $weather['condition'] ?? 'Data cuaca tidak tersedia' }}
            </div>
        @endif

        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-600 mb-2.5">
                Prediksi Cuaca 5 Hari Ke Depan
            </p>
            @if ($forecast && $forecast['available'] && count($forecast['days']) > 0)
                <div class="space-y-2">
                    @foreach ($forecast['days'] as $day)
                        <div class="flex items-center justify-between bg-slate-50 hover:bg-blue-50/60 border border-slate-200 rounded-xl px-3.5 py-2.5 text-xs transition">
                            <div class="flex items-center gap-2.5">
                                <span class="text-xl">{{ $day['icon'] }}</span>
                                <div>
                                    <p class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($day['date'])->format('D, d M') }}</p>
                                    <p class="text-slate-500">{{ $day['condition'] }}</p>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-blue-700">{{ $day['temp_min_c'] ?? '-' }}° / {{ $day['temp_max_c'] ?? '-' }}°C</p>
                                <p class="text-[11px] text-slate-500">💧 {{ $day['precipitation_prob'] ?? 0 }}% · 💨 {{ $day['wind_speed_max_kmh'] ?? '-' }} km/h</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 text-xs text-slate-500">
                    Prediksi cuaca belum tersedia untuk koordinat saat ini.
                </div>
            @endif
        </div>
    </div>

</div>

@if ($mapRoutes->isNotEmpty())
    @once
        <link rel="stylesheet" href="https://unpkg.com/maplibre-gl@5.0.1/dist/maplibre-gl.css">
        <script src="https://unpkg.com/maplibre-gl@5.0.1/dist/maplibre-gl.js"></script>
    @endonce
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const routes = @js($mapRoutes);
            const mapEl = document.getElementById('{{ $mapId }}');
            if (!routes.length || !mapEl || typeof maplibregl === 'undefined') return;

            const firstPt = routes[0].points[0] || { lat: -6.1, lon: 106.88 };

            const map = new maplibregl.Map({
                container: '{{ $mapId }}',
                center: [firstPt.lon, firstPt.lat],
                zoom: 1.7,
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
                const lineFeatures = [];
                routes.forEach(function (route) {
                    const coords = route.points.map(pt => [pt.lon, pt.lat]);
                    if (coords.length > 1) {
                        lineFeatures.push({
                            type: 'Feature',
                            properties: { shipment: route.shipment_number },
                            geometry: { type: 'LineString', coordinates: coords }
                        });
                    }

                    route.points.forEach(function (pt) {
                        let color = '#06B6D4';
                        if (pt.type === 'Origin') color = '#10B981';
                        if (pt.type === 'Destination') color = '#F43F5E';

                        const el = document.createElement('div');
                        el.style.width = '14px';
                        el.style.height = '14px';
                        el.style.borderRadius = '9999px';
                        el.style.backgroundColor = color;
                        el.style.border = '2px solid #FFFFFF';
                        el.style.boxShadow = '0 0 10px rgba(0,0,0,0.45)';
                        el.style.cursor = 'pointer';

                        new maplibregl.Marker({ element: el })
                            .setLngLat([pt.lon, pt.lat])
                            .setPopup(new maplibregl.Popup({ offset: 14 }).setHTML(
                                `<div style="color:#0F172A;font-size:12px;min-width:150px;">
                                    <strong>${pt.shipment}</strong><br>
                                    <span>${pt.name}</span><br>
                                    <small>${pt.type} · ${pt.status}</small>
                                </div>`
                            ))
                            .addTo(map);
                    });
                });

                map.addSource('cargo-routes', {
                    type: 'geojson',
                    data: { type: 'FeatureCollection', features: lineFeatures }
                });

                map.addLayer({
                    id: 'cargo-routes-line',
                    type: 'line',
                    source: 'cargo-routes',
                    paint: {
                        'line-color': '#38BDF8',
                        'line-width': 3,
                        'line-opacity': 0.9
                    }
                });

                // Animated moving Ship / Plane / Truck markers (move ONLY when IN_TRANSIT / PICKED_UP / OUT_FOR_DELIVERY)
                const vehicles = routes.map(function (route, idx) {
                    if (!route.points || route.points.length < 2) return null;
                    const mode = route.transport_mode || 'plane';
                    const icon = mode === 'ship' ? '🚢' : (mode === 'truck' ? '🚛' : '✈️');
                    const st = (route.status || '').toUpperCase();
                    // Move ONLY when actually in transit / out for delivery (CREATED, BOOKED, PICKED_UP stay at Origin)
                    const isMoving = ['IN_TRANSIT', 'OUT_FOR_DELIVERY'].includes(st);
                    const isDelivered = st === 'DELIVERED';
                    const bg = isMoving
                        ? (mode === 'ship' ? '#1E3A8A' : (mode === 'truck' ? '#047857' : '#2563EB'))
                        : (isDelivered ? '#0F766E' : '#475569');
                    const origin = route.points[0];
                    const dest = route.points[route.points.length - 1];
                    const originName = origin.name ? origin.name.split('(')[0].trim() : 'Origin';
                    const destName = dest.name ? dest.name.split('(')[0].trim() : route.shipment_number;

                    const el = document.createElement('div');
                    el.style.cssText = 'display:inline-flex;align-items:center;gap:4px;padding:2px 8px;border-radius:999px;background:' + bg + ';color:#FFF;font-size:11px;font-weight:700;border:1.5px solid #FFF;box-shadow:0 3px 10px rgba(0,0,0,0.4);cursor:pointer;white-space:nowrap;';
                    el.innerHTML = '<span>' + icon + '</span><span>' + (isMoving ? '→ ' + destName : (isDelivered ? '✓ ' + destName : '⏸ ' + originName)) + '</span>';

                    const startProg = isDelivered ? 1 : (isMoving ? ((idx * 0.25) % 0.85) : 0);
                    const startPt = isDelivered ? dest : origin;
                    const popup = new maplibregl.Popup({ offset: 14 });
                    const marker = new maplibregl.Marker({ element: el })
                        .setLngLat([startPt.lon, startPt.lat])
                        .setPopup(popup)
                        .addTo(map);

                    return {
                        route: route,
                        pts: route.points,
                        icon: icon,
                        isMoving: isMoving,
                        isDelivered: isDelivered,
                        marker: marker,
                        popup: popup,
                        progress: startProg,
                        speed: mode === 'plane' ? 0.004 : (mode === 'truck' ? 0.003 : 0.002)
                    };
                }).filter(Boolean);

                function updateVehiclePos(v) {
                    const segs = v.pts.length - 1;
                    const clamped = Math.max(0, Math.min(0.9999, v.progress));
                    const scaled = clamped * segs;
                    const i = Math.min(segs - 1, Math.floor(scaled));
                    const t = v.isDelivered ? 1 : (v.isMoving ? (scaled - i) : 0);
                    const p1 = v.pts[i], p2 = v.pts[i + 1];
                    const lon = p1.lon + (p2.lon - p1.lon) * t;
                    const lat = p1.lat + (p2.lat - p1.lat) * t;
                    v.marker.setLngLat([lon, lat]);
                    const p1Name = p1.name ? p1.name.split('(')[0].trim() : 'Hub';
                    const p2Name = p2.name ? p2.name.split('(')[0].trim() : 'Dest';
                    const stateTxt = v.isDelivered
                        ? '✅ Arrived at ' + p2Name
                        : (v.isMoving ? '🟢 Live: ' + p1Name + ' → ' + p2Name : '⏸ Standby at ' + p1Name);
                    v.popup.setHTML(
                        '<div style="color:#0F172A;font-size:12px;">' +
                        '<strong>' + v.icon + ' ' + v.route.shipment_number + '</strong><br>' +
                        '<span style="color:#047857;font-weight:700;">' + stateTxt + '</span><br>' +
                        (v.route.carrier || '') + ' &bull; Coords: ' + lat.toFixed(2) + ', ' + lon.toFixed(2) +
                        '</div>'
                    );
                }

                if (vehicles.length > 0) {
                    vehicles.forEach(updateVehiclePos);
                    setInterval(function () {
                        vehicles.forEach(function (v) {
                            if (v.isMoving) {
                                v.progress = (v.progress + v.speed) % 1;
                                updateVehiclePos(v);
                            }
                        });
                    }, 80);
                }
            });

            document.getElementById('{{ $mapId }}-search-btn')?.addEventListener('click', async function () {
                const q = (document.getElementById('{{ $mapId }}-search')?.value || '').trim();
                if (!q) return;
                try {
                    const res = await fetch('https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q));
                    const items = await res.json();
                    if (items && items[0]) {
                        map.flyTo({ center: [parseFloat(items[0].lon), parseFloat(items[0].lat)], zoom: 6.5, duration: 1100 });
                    }
                } catch (e) {}
            });
            document.getElementById('{{ $mapId }}-search')?.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); document.getElementById('{{ $mapId }}-search-btn')?.click(); }
            });

            document.getElementById('{{ $mapId }}-zoom-in')?.addEventListener('click', () => map.zoomIn({ duration: 400 }));
            document.getElementById('{{ $mapId }}-zoom-out')?.addEventListener('click', () => map.zoomOut({ duration: 400 }));
            document.getElementById('{{ $mapId }}-reset')?.addEventListener('click', () => {
                map.flyTo({ center: [firstPt.lon, firstPt.lat], zoom: 1.7, pitch: 0, bearing: 0, duration: 900 });
            });
        });
    </script>
@endif
