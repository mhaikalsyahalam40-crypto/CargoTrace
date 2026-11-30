<x-app-layout>

    <x-slot name="header">
        <span class="text-slate-100 font-bold">
            {{ request('history_only') ? 'Shipment History' : 'Shipment Management' }}
        </span>
    </x-slot>

    @php
        $prefix = match (Auth::user()->role) {
            'admin' => 'admin',
            'logistics_operator' => 'operator',
            'customer' => 'customer',
        };
    @endphp

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    {{ request('history_only') ? 'Delivered Shipment History' : 'Shipment Management' }}
                </h2>
                <p class="text-sm text-slate-400 mt-1">
                    Search, filter, and monitor shipment records and delivery delays.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 no-print">
                <a href="{{ route($prefix . '.shipments.export.csv') }}"
                   class="px-4 py-2.5 rounded-lg bg-[#0B1220] border border-slate-600 hover:border-blue-500 text-xs font-semibold text-blue-300 transition">
                    📥 Export CSV
                </a>
                <button type="button" onclick="window.print()"
                        class="px-4 py-2.5 rounded-lg bg-[#0B1220] border border-slate-600 hover:border-blue-500 text-xs font-semibold text-blue-300 transition">
                    🖨️ Export PDF
                </button>
                @if (Auth::user()->role !== 'customer')
                    <a href="{{ route($prefix . '.shipments.create') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
                        + Create Shipment
                    </a>
                @endif
            </div>
        </div>

        {{-- SEARCH AND MULTI-CRITERIA FILTER --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5 no-print">
            <form method="GET" action="{{ route($prefix . '.shipments.index') }}"
                  class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">

                @if (request('history_only'))
                    <input type="hidden" name="history_only" value="1">
                @endif

                <div class="xl:col-span-2">
                    <label class="block text-xs text-slate-300 mb-1.5">Search Reference / Cargo / Customer</label>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Shipment number (e.g. CT-...) or cargo type..."
                           class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-2.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs text-slate-300 mb-1.5">Status</label>
                    <select name="status" class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                        <option value="">All Statuses</option>
                        @foreach ($statuses as $key => $label)
                            <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-300 mb-1.5">Delay Status</label>
                    <select name="delay_status" class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                        <option value="">All</option>
                        <option value="delayed" @selected(request('delay_status') === 'delayed')>Delayed Only</option>
                        <option value="on_time" @selected(request('delay_status') === 'on_time')>On Time Only</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-300 mb-1.5">Carrier</label>
                    <select name="carrier_id" class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                        <option value="">All Carriers</option>
                        @foreach ($carriers as $carrier)
                            <option value="{{ $carrier->id }}" @selected((string) request('carrier_id') === (string) $carrier->id)>
                                {{ $carrier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-300 mb-1.5">Origin</label>
                    <select name="origin_location_id" class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                        <option value="">All Origins</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected((string) request('origin_location_id') === (string) $location->id)>
                                {{ $location->name }} ({{ $location->city }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-300 mb-1.5">Destination</label>
                    <select name="destination_location_id" class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                        <option value="">All Destinations</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" @selected((string) request('destination_location_id') === (string) $location->id)>
                                {{ $location->name }} ({{ $location->city }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs text-slate-300 mb-1.5">From Date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}"
                               class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-300 mb-1.5">To Date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}"
                               class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs text-slate-300 mb-1.5">Sort By</label>
                    <select name="sort_by" class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                        <option value="created_at" @selected(request('sort_by', 'created_at') === 'created_at')>Created Date</option>
                        <option value="shipment_number" @selected(request('sort_by') === 'shipment_number')>Shipment Number</option>
                        <option value="expected_arrival_at" @selected(request('sort_by') === 'expected_arrival_at')>Expected Arrival</option>
                        <option value="estimated_arrival_at" @selected(request('sort_by') === 'estimated_arrival_at')>ETA</option>
                        <option value="delay_minutes" @selected(request('sort_by') === 'delay_minutes')>Delay Duration</option>
                        <option value="current_status" @selected(request('sort_by') === 'current_status')>Status</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs text-slate-300 mb-1.5">Direction</label>
                    <select name="sort_dir" class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-3 py-2.5 text-sm">
                        <option value="desc" @selected(request('sort_dir', 'desc') === 'desc')>Descending</option>
                        <option value="asc" @selected(request('sort_dir') === 'asc')>Ascending</option>
                    </select>
                </div>

                <div class="xl:col-span-2 flex items-end gap-3">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold">
                        Apply Filters
                    </button>

                    <a href="{{ route($prefix . '.shipments.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-2.5 rounded-lg text-sm">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- SHIPMENT TABLE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">
            <div class="p-5 border-b border-slate-700/60 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-100">Shipment Records</h3>
                    <p class="text-sm text-slate-400 mt-1">Total records: {{ $shipments->total() }}</p>
                </div>
            </div>

            @if ($shipments->isEmpty())
                <div class="p-12 text-center">
                    <div class="text-4xl text-blue-400 mb-3">▣</div>
                    <h4 class="text-slate-200 font-semibold">No shipments found</h4>
                    <p class="text-sm text-slate-500 mt-2">Adjust filters or create a shipment record.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-[#1E293B] text-slate-400 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-4">Shipment Number</th>
                                <th class="px-5 py-4">Customer</th>
                                <th class="px-5 py-4">Carrier</th>
                                <th class="px-5 py-4">Route</th>
                                <th class="px-5 py-4">ETA</th>
                                <th class="px-5 py-4">Delay</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Action</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-700/60">
                            @foreach ($shipments as $shipment)
                                @php
                                    $statusColors = [
                                        'created' => 'bg-slate-500/20 text-slate-300',
                                        'booked' => 'bg-indigo-500/20 text-indigo-300',
                                        'picked_up' => 'bg-sky-500/20 text-sky-300',
                                        'in_transit' => 'bg-blue-500/20 text-blue-300',
                                        'delivered' => 'bg-emerald-500/20 text-emerald-300',
                                    ];
                                    $delayColors = [
                                        'low' => 'bg-amber-500/20 text-amber-300',
                                        'medium' => 'bg-orange-500/20 text-orange-300',
                                        'high' => 'bg-red-500/20 text-red-300',
                                    ];
                                @endphp

                                <tr class="text-sm text-slate-300 hover:bg-blue-900/20">
                                    <td class="px-5 py-4 font-semibold text-blue-400 whitespace-nowrap">
                                        <a href="{{ route($prefix . '.shipments.show', $shipment) }}" class="hover:underline">
                                            {{ $shipment->shipment_number }}
                                        </a>
                                        <p class="text-xs text-slate-400 font-normal mt-0.5">{{ $shipment->cargo_type }}</p>
                                    </td>

                                    <td class="px-5 py-4">{{ $shipment->customer?->name ?? 'N/A' }}</td>
                                    <td class="px-5 py-4">{{ $shipment->carrier?->name ?? 'Unassigned' }}</td>

                                    <td class="px-5 py-4 text-xs">
                                        <span class="text-slate-200">{{ $shipment->origin?->city ?? 'N/A' }}</span>
                                        <span class="text-slate-500 mx-1">→</span>
                                        <span class="text-slate-200">{{ $shipment->destination?->city ?? 'N/A' }}</span>
                                    </td>

                                    <td class="px-5 py-4 text-xs whitespace-nowrap">
                                        {{ ($shipment->estimated_arrival_at ?? $shipment->expected_arrival_at)?->format('d M Y H:i') ?? 'Not set' }}
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        @if ($shipment->isDelayed())
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $delayColors[$shipment->delay_severity] ?? 'bg-amber-500/20 text-amber-300' }}">
                                                {{ strtoupper($shipment->delay_severity ?? 'LOW') }} (+{{ round($shipment->delay_minutes / 60, 1) }}h)
                                            </span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs bg-emerald-500/15 text-emerald-300">On Time</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$shipment->current_status] ?? 'bg-slate-500/20 text-slate-300' }}">
                                            {{ strtoupper($shipment->current_status) }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route($prefix . '.shipments.show', $shipment) }}"
                                               class="text-blue-400 hover:text-blue-300">View</a>

                                            @if (Auth::user()->role !== 'customer')
                                                <a href="{{ route($prefix . '.shipments.edit', $shipment) }}"
                                                   class="text-amber-400 hover:text-amber-300">Edit</a>

                                                @if (!$shipment->isDelivered())
                                                    <form method="POST"
                                                          action="{{ route($prefix . '.shipments.destroy', $shipment) }}"
                                                          onsubmit="return confirm('Delete this shipment?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-400 hover:text-red-300">Delete</button>
                                                    </form>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="p-5 border-t border-slate-700/60">
                    {{ $shipments->links() }}
                </div>
            @endif
        </div>

    </div>

</x-app-layout>
