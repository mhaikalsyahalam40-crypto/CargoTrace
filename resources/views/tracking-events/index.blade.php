<x-app-layout>

    @php
        $prefix = auth()->user()->role === 'admin'
            ? 'admin'
            : 'operator';
    @endphp

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Tracking Events Management
        </h2>
    </x-slot>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Tracking Events
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Monitor shipment movements and delivery activities.
                </p>
            </div>

            <a href="{{ route($prefix . '.tracking-events.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
                + Add Tracking Event
            </a>

        </div>

        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-lg p-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            @foreach([
                ['Total Events', $stats['total'], '▤'],
                ['In Transit', $stats['in_transit'], '⇄'],
                ['Delivered', $stats['delivered'], '✓'],
                ['Events Today', $stats['today'], '◷']
            ] as $stat)

                <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                    <p class="text-sm text-slate-400">
                        {{ $stat[0] }}
                    </p>

                    <div class="flex items-center justify-between mt-3">

                        <h3 class="text-3xl font-bold text-slate-100">
                            {{ $stat[1] }}
                        </h3>

                        <span class="text-2xl text-blue-400">
                            {{ $stat[2] }}
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

        {{-- SEARCH AND FILTER --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

            <form method="GET"
                  action="{{ route($prefix . '.tracking-events.index') }}"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search shipment, event, location..."
                    class="bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                <select name="status"
                        class="bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                    <option value="">All Statuses</option>

                    @foreach([
                        'created' => 'Created',
                        'in_transit' => 'In Transit',
                        'delivered' => 'Delivered',
                        'delayed' => 'Delayed',
                        'cancelled' => 'Cancelled'
                    ] as $value => $label)

                        <option value="{{ $value }}"
                            @selected(request('status') === $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

                <div class="flex gap-2">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                        Search
                    </button>

                    <a href="{{ route($prefix . '.tracking-events.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg">
                        Reset
                    </a>

                </div>

            </form>

        </div>

        {{-- TRACKING TABLE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    Tracking History
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Latest shipment tracking activities.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-[#0B1220] text-slate-400 uppercase text-xs">

                        <tr>
                            <th class="px-5 py-4">Shipment</th>
                            <th class="px-5 py-4">Customer</th>
                            <th class="px-5 py-4">Event Type</th>
                            <th class="px-5 py-4">Location</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Event Time</th>
                            <th class="px-5 py-4">Action</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-700/60">

                        @forelse($trackingEvents as $event)

                            <tr class="hover:bg-[#1e3a5f]/40">

                                <td class="px-5 py-4">
                                    <p class="font-semibold text-blue-400">
                                        {{ $event->shipment?->shipment_number ?? 'N/A' }}
                                    </p>
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $event->shipment?->customer?->name ?? 'N/A' }}
                                </td>

                                <td class="px-5 py-4 text-slate-200">
                                    {{ ucfirst(str_replace('_', ' ', $event->event_type)) }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $event->location?->name ?? 'Unknown' }}
                                </td>

                                <td class="px-5 py-4">

                                    @php
                                        $colors = [
                                            'created' => 'bg-slate-500/20 text-slate-300',
                                            'in_transit' => 'bg-blue-500/20 text-blue-400',
                                            'delivered' => 'bg-emerald-500/20 text-emerald-400',
                                            'delayed' => 'bg-amber-500/20 text-amber-400',
                                            'cancelled' => 'bg-red-500/20 text-red-400',
                                        ];

                                        $status = $event->status;
                                    @endphp

                                    @if($status)

                                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$status] ?? 'bg-slate-500/20 text-slate-300' }}">
                                            {{ ucfirst(str_replace('_', ' ', $status)) }}
                                        </span>

                                    @else

                                        <span class="text-slate-500">-</span>

                                    @endif

                                </td>

                                <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                    {{ $event->event_time?->format('d M Y, H:i') ?? '-' }}
                                </td>

                                <td class="px-5 py-4">

                                    <div class="flex gap-3">

                                        <a href="{{ route($prefix . '.tracking-events.show', $event) }}"
                                           class="text-blue-400 hover:text-blue-300">
                                            View
                                        </a>

                                        <a href="{{ route($prefix . '.tracking-events.edit', $event) }}"
                                           class="text-amber-400 hover:text-amber-300">
                                            Edit
                                        </a>

                                        @if (auth()->user()->role === 'admin')
                                            <form method="POST"
                                                  action="{{ route('admin.tracking-events.destroy', $event) }}"
                                                  onsubmit="return confirm('Delete this tracking event?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-400 hover:text-red-300">
                                                    Delete
                                                </button>

                                            </form>
                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center py-12 text-slate-400">
                                    No tracking events found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- PAGINATION --}}
            <div class="p-5 border-t border-slate-700/60">
                {{ $trackingEvents->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
