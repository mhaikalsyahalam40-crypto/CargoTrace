<x-app-layout>
    <x-slot name="header">
        <span class="text-slate-900 font-bold">
            Logistics Operator Dashboard
        </span>
    </x-slot>

    @php
        $cards = $analytics['cards'];
        $trend = $analytics['trend'];
        $donut = $analytics['status_donut'];
        $topDest = $analytics['top_destinations'];
        $monthly = $analytics['monthly_performance'];
        $days = $analytics['days'];
        $granularity = $analytics['granularity'];
        $donutTotal = array_sum(array_column($donut, 'count'));
    @endphp

    <div class="space-y-6">

        {{-- HEADER + DATE RANGE FILTER + QUICK ACTIONS --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Welcome, {{ Auth::user()->name }}!
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Manage shipments, record tracking events, and resolve operational exceptions.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <form method="GET" action="{{ route('operator.dashboard') }}" class="flex items-center gap-2">
                    <input type="hidden" name="granularity" value="{{ $granularity }}">
                    <select name="days"
                            onchange="this.form.submit()"
                            class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm font-medium text-slate-700 shadow-sm focus:border-blue-500 outline-none">
                        <option value="7" @selected($days === 7)>Last 7 Days</option>
                        <option value="30" @selected($days === 30)>Last 30 Days</option>
                        <option value="90" @selected($days === 90)>Last 90 Days</option>
                        <option value="365" @selected($days === 365)>Last 12 Months</option>
                    </select>
                </form>

                <a href="{{ route('operator.shipments.create') }}"
                   class="bg-[#2563EB] hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold shadow-sm transition">
                    + Create Shipment
                </a>
            </div>
        </div>

        {{-- 4 KPI STAT CARDS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            {{-- Total Shipments --}}
            <div class="relative overflow-hidden bg-gradient-to-br from-white to-blue-50/90 border border-blue-100 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Shipments</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-0.5">{{ number_format($cards['total']['count']) }}</p>
                    </div>
                </div>
                <p class="text-xs font-medium mt-3 {{ $cards['total']['change']['direction'] === 'down' ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ $cards['total']['change']['direction'] === 'down' ? '↓' : '↑' }}
                    {{ $cards['total']['change']['value'] }}%
                    <span class="text-slate-500 font-normal">from previous {{ $days }}d ({{ $cards['total']['period_count'] }} new)</span>
                </p>
            </div>

            {{-- Delivered --}}
            <div class="relative overflow-hidden bg-gradient-to-br from-white to-emerald-50/90 border border-emerald-100 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Delivered</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-0.5">{{ number_format($cards['delivered']['count']) }}</p>
                    </div>
                </div>
                <p class="text-xs font-medium mt-3 {{ $cards['delivered']['change']['direction'] === 'down' ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ $cards['delivered']['change']['direction'] === 'down' ? '↓' : '↑' }}
                    {{ $cards['delivered']['change']['value'] }}%
                    <span class="text-slate-500 font-normal">from previous {{ $days }}d</span>
                </p>
            </div>

            {{-- In Transit --}}
            <div class="relative overflow-hidden bg-gradient-to-br from-white to-sky-50/90 border border-sky-100 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-sky-100 text-blue-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">In Transit</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-0.5">{{ number_format($cards['in_transit']['count']) }}</p>
                    </div>
                </div>
                <p class="text-xs font-medium mt-3 {{ $cards['in_transit']['change']['direction'] === 'down' ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ $cards['in_transit']['change']['direction'] === 'down' ? '↓' : '↑' }}
                    {{ $cards['in_transit']['change']['value'] }}%
                    <span class="text-slate-500 font-normal">from previous {{ $days }}d</span>
                </p>
            </div>

            {{-- Pending --}}
            <div class="relative overflow-hidden bg-gradient-to-br from-white to-amber-50/90 border border-amber-100 rounded-2xl p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Pending</p>
                        <p class="text-3xl font-extrabold text-slate-900 mt-0.5">{{ number_format($cards['pending']['count']) }}</p>
                    </div>
                </div>
                <p class="text-xs font-medium mt-3 {{ $cards['pending']['change']['direction'] === 'down' ? 'text-rose-600' : 'text-emerald-600' }}">
                    {{ $cards['pending']['change']['direction'] === 'down' ? '↓' : '↑' }}
                    {{ $cards['pending']['change']['value'] }}%
                    <span class="text-slate-500 font-normal">from previous {{ $days }}d</span>
                </p>
            </div>

        </div>

        {{-- ROW 2: SHIPMENT TREND (LINE CHART) + SHIPMENT STATUS (DONUT CHART) --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

            {{-- SHIPMENT TREND --}}
            <div class="xl:col-span-8 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Shipment Trend</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Tren pengiriman operasional dalam {{ $days }} hari terakhir</p>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="hidden sm:flex items-center gap-3 text-xs font-medium text-slate-600">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#2563EB]"></span> Total</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#10B981]"></span> Delivered</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#F59E0B]"></span> Pending</span>
                        </div>

                        <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-semibold">
                            @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $gKey => $gLabel)
                                <a href="{{ route('operator.dashboard', ['days' => $days, 'granularity' => $gKey]) }}"
                                   class="px-3 py-1 rounded-lg transition {{ $granularity === $gKey ? 'bg-white text-blue-600 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                                    {{ $gLabel }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="h-72">
                    <canvas id="operator-trend-chart"></canvas>
                </div>
            </div>

            {{-- SHIPMENT STATUS DONUT --}}
            <div class="xl:col-span-4 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Shipment Status</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Persentase status pengiriman aktual</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-12 items-center gap-4 my-4">
                    <div class="xl:col-span-6 relative h-44 flex items-center justify-center">
                        <canvas id="operator-status-donut"></canvas>
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-extrabold text-slate-900">{{ number_format($donutTotal) }}</span>
                            <span class="text-xs text-slate-500">Total</span>
                        </div>
                    </div>

                    <div class="xl:col-span-6 space-y-3">
                        @foreach ($donut as $item)
                            <div class="flex items-center justify-between text-xs">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full shrink-0" style="background-color: {{ $item['color'] }}"></span>
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $item['label'] }}</p>
                                        <p class="text-slate-500">{{ $item['pct'] }}% ({{ $item['count'] }})</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        {{-- ROW 3: TOP DESTINATION + MONTHLY PERFORMANCE --}}
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

            {{-- TOP DESTINATION --}}
            <div class="xl:col-span-6 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Top Destination</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Wilayah tujuan pengiriman terbanyak</p>
                    </div>
                    <a href="{{ route('operator.locations.index') }}" class="text-xs font-semibold text-blue-600 hover:text-blue-700">
                        Lihat Detail →
                    </a>
                </div>

                @if (empty($topDest))
                    <div class="py-10 text-center text-sm text-slate-500">
                        Belum ada data tujuan pengiriman.
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($topDest as $idx => $dest)
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-800">
                                        <span class="text-slate-400 mr-2">{{ $idx + 1 }}</span>
                                        {{ $dest['name'] }}
                                    </span>
                                    <span class="font-bold text-slate-900">{{ $dest['pct'] }}% <span class="text-xs font-normal text-slate-500">({{ $dest['count'] }})</span></span>
                                </div>
                                <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-[#2563EB] to-[#38BDF8] rounded-full" style="width: {{ max(4, $dest['pct']) }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- MONTHLY PERFORMANCE --}}
            <div class="xl:col-span-6 bg-white border border-slate-200/80 rounded-2xl p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Monthly Performance</h3>
                        <p class="text-xs text-slate-500 mt-0.5">Perbandingan jumlah pengiriman per bulan</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-semibold text-slate-600">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#60A5FA]"></span> {{ $monthly['prev_year_label'] }}</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#0F2A56]"></span> {{ $monthly['curr_year_label'] }}</span>
                    </div>
                </div>

                <div class="h-56">
                    <canvas id="operator-monthly-bar"></canvas>
                </div>
            </div>

        </div>

        {{-- LIVE 3D GLOBE MAP & WEATHER FORECAST --}}
        <x-dashboard-map-weather
            :map-routes="$mapRoutes"
            :weather-location-name="$weatherLocationName"
            :focus-shipment-number="$focusShipmentNumber"
            :weather="$dashboardWeather"
            :forecast="$dashboardForecast"
            map-id="operator-circular-map" />

        {{-- RECENT SHIPMENTS --}}
        <div class="bg-white border border-slate-200/80 rounded-2xl overflow-hidden shadow-sm">
            <div class="p-5 border-b border-slate-100 flex items-center justify-between flex-wrap gap-3">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Recent Shipments</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Monitor the latest operational shipment activities.</p>
                </div>
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('operator.shipments.export.csv') }}" class="px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs font-semibold text-blue-600 hover:bg-blue-50">📥 Export CSV</a>
                    <button type="button" onclick="window.print()" class="px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-xs font-semibold text-blue-600 hover:bg-blue-50">🖨️ Export PDF</button>
                    <a href="{{ route('operator.shipments.index') }}" class="text-sm text-blue-600 hover:text-blue-700 font-semibold ml-1">
                        View All →
                    </a>
                </div>
            </div>

            @if ($recentShipments->isEmpty())
                <div class="p-10 text-center text-sm text-slate-500">
                    No shipments available.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-3.5">Shipment Number</th>
                                <th class="px-5 py-3.5">Customer</th>
                                <th class="px-5 py-3.5">Carrier</th>
                                <th class="px-5 py-3.5">Origin</th>
                                <th class="px-5 py-3.5">Destination</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5">Delay</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($recentShipments as $shipment)
                                <tr class="text-sm text-slate-700 hover:bg-blue-50/50 transition">
                                    <td class="px-5 py-3.5 font-semibold">
                                        <a href="{{ route('operator.shipments.show', $shipment) }}" class="text-blue-600 hover:text-blue-700">
                                            {{ $shipment->shipment_number }}
                                        </a>
                                    </td>
                                    <td class="px-5 py-3.5">{{ $shipment->customer?->name ?? 'N/A' }}</td>
                                    <td class="px-5 py-3.5">{{ $shipment->carrier?->name ?? 'Not assigned' }}</td>
                                    <td class="px-5 py-3.5">{{ $shipment->origin?->name ?? 'N/A' }}</td>
                                    <td class="px-5 py-3.5">{{ $shipment->destination?->name ?? 'N/A' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700">
                                            {{ strtoupper($shipment->current_status) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5">
                                        @if ($shipment->isDelayed())
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700">
                                                {{ strtoupper($shipment->delay_severity) }} ({{ round($shipment->delay_minutes / 60, 1) }}h)
                                            </span>
                                        @else
                                            <span class="text-emerald-600 font-semibold text-xs">On Time</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Chart === 'undefined') return;

            const trendData = @js($trend);
            const donutData = @js($donut);
            const monthlyData = @js($monthly);

            const trendCtx = document.getElementById('operator-trend-chart');
            if (trendCtx) {
                new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: trendData.labels,
                        datasets: [
                            {
                                label: 'Total',
                                data: trendData.total,
                                borderColor: '#2563EB',
                                backgroundColor: 'rgba(37, 99, 235, 0.12)',
                                tension: 0.4,
                                fill: true,
                                pointRadius: 3,
                                pointHoverRadius: 6
                            },
                            {
                                label: 'Delivered',
                                data: trendData.delivered,
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.08)',
                                tension: 0.4,
                                fill: true,
                                pointRadius: 3,
                                pointHoverRadius: 6
                            },
                            {
                                label: 'Pending',
                                data: trendData.pending,
                                borderColor: '#F59E0B',
                                backgroundColor: 'rgba(245, 158, 11, 0.08)',
                                tension: 0.4,
                                fill: true,
                                pointRadius: 3,
                                pointHoverRadius: 6
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: { mode: 'index', intersect: false },
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#64748B', maxTicksLimit: 8 } },
                            y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { precision: 0, color: '#64748B' } }
                        }
                    }
                });
            }

            const donutCtx = document.getElementById('operator-status-donut');
            if (donutCtx) {
                new Chart(donutCtx, {
                    type: 'doughnut',
                    data: {
                        labels: donutData.map(d => d.label),
                        datasets: [{
                            data: donutData.map(d => d.count),
                            backgroundColor: donutData.map(d => d.color),
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: { legend: { display: false } }
                    }
                });
            }

            const barCtx = document.getElementById('operator-monthly-bar');
            if (barCtx) {
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: monthlyData.labels,
                        datasets: [
                            {
                                label: monthlyData.prev_year_label,
                                data: monthlyData.prev_year,
                                backgroundColor: '#60A5FA',
                                borderRadius: 6,
                                barPercentage: 0.65
                            },
                            {
                                label: monthlyData.curr_year_label,
                                data: monthlyData.curr_year,
                                backgroundColor: '#0F2A56',
                                borderRadius: 6,
                                barPercentage: 0.65
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            x: { grid: { display: false }, ticks: { color: '#64748B' } },
                            y: { beginAtZero: true, grid: { color: '#F1F5F9' }, ticks: { precision: 0, color: '#64748B' } }
                        }
                    }
                });
            }
        });
    </script>
</x-app-layout>
