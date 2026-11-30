@props(['stats', 'charts', 'chartPrefix' => 'main'])

{{-- REQUIRED ANALYTICS METRICS --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">Total Shipments</p>
        <h3 class="text-3xl font-bold text-blue-400 mt-3">{{ $stats['total_shipments'] }}</h3>
        <p class="text-xs text-slate-500 mt-2">All tracked shipment records</p>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">In Transit</p>
        <h3 class="text-3xl font-bold text-cyan-400 mt-3">{{ $stats['in_transit'] }}</h3>
        <p class="text-xs text-slate-500 mt-2">Currently moving along route</p>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">Delivered</p>
        <h3 class="text-3xl font-bold text-emerald-400 mt-3">{{ $stats['delivered'] }}</h3>
        <p class="text-xs text-slate-500 mt-2">Completed deliveries</p>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">Delayed Shipments</p>
        <h3 class="text-3xl font-bold text-amber-400 mt-3">{{ $stats['delayed_shipments'] }}</h3>
        <p class="text-xs text-slate-500 mt-2">Delay rate: {{ $stats['delay_rate'] }}%</p>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">Open Exceptions</p>
        <h3 class="text-3xl font-bold text-red-400 mt-3">{{ $stats['open_exceptions'] }}</h3>
        <p class="text-xs text-slate-500 mt-2">Exception rate: {{ $stats['exception_rate'] }}%</p>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">Pending Processing</p>
        <h3 class="text-3xl font-bold text-slate-100 mt-3">{{ $stats['pending_processing'] }}</h3>
        <p class="text-xs text-slate-500 mt-2">Created, booked, or picked up</p>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">Delay Rate</p>
        <h3 class="text-3xl font-bold text-amber-300 mt-3">{{ $stats['delay_rate'] }}%</h3>
        <p class="text-xs text-slate-500 mt-2">ETA &gt; Expected Arrival</p>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
        <p class="text-sm text-slate-400">Exception Rate</p>
        <h3 class="text-3xl font-bold text-rose-400 mt-3">{{ $stats['exception_rate'] }}%</h3>
        <p class="text-xs text-slate-500 mt-2">Shipments with reported incidents</p>
    </div>
</div>

{{-- CHART.JS ANALYTICS --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">
        <div class="mb-4">
            <h3 class="text-lg font-bold text-slate-100">Shipments by Status</h3>
            <p class="text-xs text-slate-400 mt-1">Lifecycle distribution calculated from database records.</p>
        </div>
        <div class="h-64 relative">
            <canvas id="{{ $chartPrefix }}-status-chart"></canvas>
        </div>
    </div>

    <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">
        <div class="mb-4">
            <h3 class="text-lg font-bold text-slate-100">Shipments by Carrier</h3>
            <p class="text-xs text-slate-400 mt-1">Volume breakdown across logistics carriers.</p>
        </div>
        <div class="h-64 relative">
            <canvas id="{{ $chartPrefix }}-carrier-chart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') {
            return;
        }

        const statusData = @js($charts['by_status']);
        const carrierData = @js($charts['by_carrier']);

        const statusCanvas = document.getElementById('{{ $chartPrefix }}-status-chart');
        if (statusCanvas) {
            new Chart(statusCanvas, {
                type: 'doughnut',
                data: {
                    labels: statusData.map(item => item.label),
                    datasets: [{
                        data: statusData.map(item => item.count),
                        backgroundColor: ['#64748b', '#6366f1', '#0ea5e9', '#3b82f6', '#10b981'],
                        borderColor: '#172554',
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#cbd5e1' }
                        }
                    }
                }
            });
        }

        const carrierCanvas = document.getElementById('{{ $chartPrefix }}-carrier-chart');
        if (carrierCanvas) {
            new Chart(carrierCanvas, {
                type: 'bar',
                data: {
                    labels: carrierData.map(item => item.label),
                    datasets: [{
                        label: 'Shipments',
                        data: carrierData.map(item => item.count),
                        backgroundColor: '#3b82f6',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { color: '#94a3b8', precision: 0 },
                            grid: { color: 'rgba(148, 163, 184, 0.15)' }
                        },
                        x: {
                            ticks: { color: '#94a3b8' },
                            grid: { display: false }
                        }
                    },
                    plugins: {
                        legend: {
                            labels: { color: '#cbd5e1' }
                        }
                    }
                }
            });
        }
    });
</script>
