<x-app-layout>

    <x-slot name="header">
        <span class="text-slate-100 font-bold">Track Shipment</span>
    </x-slot>

    <div class="max-w-4xl space-y-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-100">Track Your Shipment</h2>
            <p class="text-sm text-slate-400 mt-1">
                Enter your shipment number to open its live timeline, ETA analysis, and route map.
            </p>
        </div>

        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">
            <form method="GET" action="{{ route('customer.shipments.track') }}" class="flex flex-col sm:flex-row gap-3">
                <input type="text"
                       name="shipment_number"
                       value="{{ request('shipment_number') }}"
                       required
                       placeholder="e.g. CT-20261120-DEMO01"
                       class="flex-1 bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                    Track Now
                </button>
            </form>
        </div>

        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">
            <div class="p-5 border-b border-slate-700/60">
                <h3 class="font-bold text-slate-100">Your Shipments</h3>
            </div>
            <div class="divide-y divide-slate-700/60">
                @forelse ($activeShipments as $shipment)
                    <a href="{{ route('customer.shipments.show', $shipment) }}"
                       class="p-5 flex items-center justify-between hover:bg-blue-900/20 transition">
                        <div>
                            <p class="font-bold text-blue-400">{{ $shipment->shipment_number }}</p>
                            <p class="text-xs text-slate-400 mt-1">
                                {{ $shipment->origin?->city ?? 'N/A' }} → {{ $shipment->destination?->city ?? 'N/A' }} · {{ $shipment->cargo_type }}
                            </p>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs bg-blue-500/20 text-blue-300">
                            {{ strtoupper($shipment->current_status) }}
                        </span>
                    </a>
                @empty
                    <div class="p-8 text-center text-sm text-slate-400">No shipments registered to your account.</div>
                @endforelse
            </div>
        </div>
    </div>

</x-app-layout>
