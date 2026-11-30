<x-app-layout>

    @php
        $prefix = auth()->user()->role === 'admin'
            ? 'admin'
            : 'operator';
    @endphp

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Tracking Event Details
        </h2>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Tracking Event Details
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    View complete shipment tracking information.
                </p>
            </div>

            <div class="flex gap-3">

                <a href="{{ route($prefix . '.tracking-events.edit', $trackingEvent) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold">
                    Edit Event
                </a>

                <a href="{{ route($prefix . '.tracking-events.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg text-sm">
                    Back
                </a>

            </div>

        </div>

        {{-- SHIPMENT INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <p class="text-xs text-slate-400 uppercase tracking-wider">
                    Shipment Number
                </p>

                <h3 class="text-2xl font-bold text-blue-400 mt-2">
                    {{ $trackingEvent->shipment?->shipment_number ?? 'N/A' }}
                </h3>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-slate-400">Customer</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $trackingEvent->shipment?->customer?->name ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Carrier</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $trackingEvent->shipment?->carrier?->name ?? 'Not assigned' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Origin</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $trackingEvent->shipment?->origin?->name ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Destination</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $trackingEvent->shipment?->destination?->name ?? 'N/A' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- TRACKING EVENT INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <h3 class="text-lg font-bold text-slate-100">
                    Event Information
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Details of the recorded tracking activity.
                </p>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-slate-400">Event Type</p>

                    <p class="text-slate-100 font-semibold mt-2">
                        {{ ucfirst(str_replace('_', ' ', $trackingEvent->event_type)) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Shipment Status</p>

                    @php
                        $colors = [
                            'created' => 'bg-slate-500/20 text-slate-300',
                            'in_transit' => 'bg-blue-500/20 text-blue-400',
                            'delivered' => 'bg-emerald-500/20 text-emerald-400',
                            'delayed' => 'bg-amber-500/20 text-amber-400',
                            'cancelled' => 'bg-red-500/20 text-red-400',
                        ];
                    @endphp

                    @if($trackingEvent->status)

                        <div class="mt-2">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$trackingEvent->status] ?? 'bg-slate-500/20 text-slate-300' }}">
                                {{ ucfirst(str_replace('_', ' ', $trackingEvent->status)) }}
                            </span>
                        </div>

                    @else

                        <p class="text-slate-400 mt-2">
                            No status change
                        </p>

                    @endif

                </div>

                <div>
                    <p class="text-xs text-slate-400">Current Location</p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $trackingEvent->location?->name ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Recorded By</p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $trackingEvent->user?->name ?? 'System' }}
                    </p>
                </div>

                <div class="md:col-span-2">

                    <p class="text-xs text-slate-400">
                        Event Date and Time
                    </p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $trackingEvent->event_time?->format('d F Y, H:i:s') ?? '-' }}
                    </p>

                </div>

            </div>

        </div>

        {{-- GEOGRAPHIC COORDINATES --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <h3 class="text-lg font-bold text-slate-100">
                    Geographic Coordinates
                </h3>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-5">

                <div class="bg-[#0B1220] border border-slate-700 rounded-lg p-4">

                    <p class="text-xs text-slate-400">
                        Latitude
                    </p>

                    <p class="text-xl font-bold text-blue-400 mt-2">
                        {{ $trackingEvent->latitude ?? 'Not provided' }}
                    </p>

                </div>

                <div class="bg-[#0B1220] border border-slate-700 rounded-lg p-4">

                    <p class="text-xs text-slate-400">
                        Longitude
                    </p>

                    <p class="text-xl font-bold text-blue-400 mt-2">
                        {{ $trackingEvent->longitude ?? 'Not provided' }}
                    </p>

                </div>

            </div>

        </div>

        {{-- DESCRIPTION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <h3 class="text-lg font-bold text-slate-100">
                    Event Description
                </h3>

            </div>

            <div class="p-6">

                <p class="text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $trackingEvent->description ?: 'No description provided.' }}
                </p>

            </div>

        </div>

        {{-- RECORD INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            <h3 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-5">
                Record Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-xs text-slate-400">
                        Created At
                    </p>

                    <p class="text-sm text-slate-100 mt-2">
                        {{ $trackingEvent->created_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">
                        Last Updated
                    </p>

                    <p class="text-sm text-slate-100 mt-2">
                        {{ $trackingEvent->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
