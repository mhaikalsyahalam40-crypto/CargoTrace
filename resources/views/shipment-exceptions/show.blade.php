<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Shipment Exception Details
        </h2>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        {{-- NOTIFICATION --}}
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-lg p-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Exception Details
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Complete information about the shipment incident.
                </p>
            </div>

            @php
                $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'operator';
            @endphp

            <div class="flex gap-3">

                <a href="{{ route($routePrefix . '.shipment-exceptions.edit', $exception) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold">
                    Edit Exception
                </a>

                <a href="{{ route($routePrefix . '.shipment-exceptions.index') }}"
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
                    {{ $exception->shipment->shipment_number ?? 'N/A' }}
                </h3>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-slate-400">Customer</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $exception->shipment->customer->name ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Carrier</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $exception->shipment->carrier->name ?? 'Not assigned' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Origin</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $exception->shipment->origin->name ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Destination</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $exception->shipment->destination->name ?? 'N/A' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- EXCEPTION INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <h3 class="text-lg font-bold text-slate-100">
                    Exception Information
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Details of the reported shipment problem.
                </p>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-slate-400">Exception Type</p>
                    <p class="text-slate-100 font-semibold mt-2">
                        {{ ucwords(str_replace('_', ' ', $exception->exception_type)) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Severity</p>

                    @php
                        $severityColors = [
                            'low' => 'bg-slate-500/20 text-slate-300',
                            'medium' => 'bg-blue-500/20 text-blue-400',
                            'high' => 'bg-amber-500/20 text-amber-400',
                            'critical' => 'bg-red-500/20 text-red-400',
                        ];
                    @endphp

                    <div class="mt-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $severityColors[$exception->severity] ?? 'bg-slate-500/20 text-slate-300' }}">
                            {{ ucfirst($exception->severity) }}
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Current Status</p>

                    @php
                        $statusColors = [
                            'open' => 'bg-red-500/20 text-red-400',
                            'investigating' => 'bg-amber-500/20 text-amber-400',
                            'resolved' => 'bg-emerald-500/20 text-emerald-400',
                            'closed' => 'bg-slate-500/20 text-slate-300',
                        ];
                    @endphp

                    <div class="mt-2">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$exception->status] ?? 'bg-slate-500/20 text-slate-300' }}">
                            {{ ucfirst($exception->status) }}
                        </span>
                    </div>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Reported By</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $exception->reporter->name ?? 'System' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Detected At</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $exception->detected_at?->format('d F Y, H:i:s') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Resolved At</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $exception->resolved_at?->format('d F Y, H:i:s') ?? 'Not resolved yet' }}
                    </p>
                </div>

            </div>

        </div>

        {{-- DESCRIPTION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">
                <h3 class="text-lg font-bold text-slate-100">
                    Exception Description
                </h3>
            </div>

            <div class="p-6">
                <p class="text-slate-300 leading-relaxed whitespace-pre-line">
                    {{ $exception->description }}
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
                    <p class="text-xs text-slate-400">Created At</p>
                    <p class="text-sm text-slate-100 mt-2">
                        {{ $exception->created_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Last Updated</p>
                    <p class="text-sm text-slate-100 mt-2">
                        {{ $exception->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
