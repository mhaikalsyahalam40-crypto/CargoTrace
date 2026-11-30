<x-app-layout>

    <x-slot name="header">
        <span class="font-bold text-slate-100">Carrier Details</span>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">Carrier Details</h2>
                <p class="text-sm text-slate-400 mt-1">
                    View logistics company information.
                </p>
            </div>

            @php
                $isAdmin = auth()->user()->role === 'admin';
                $routePrefix = $isAdmin ? 'admin' : 'operator';
            @endphp

            <div class="flex gap-3">

                @if ($isAdmin)
                    <a href="{{ route('admin.carriers.edit', $carrier) }}"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold">
                        Edit Carrier
                    </a>
                @endif

                <a href="{{ route($routePrefix . '.carriers.index') }}"
                    class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg text-sm">
                    Back
                </a>

            </div>

        </div>

        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            <div class="flex items-center justify-between border-b border-slate-700 pb-5 mb-5">

                <div>
                    <p class="text-sm text-slate-400">Company Name</p>
                    <h3 class="text-2xl font-bold text-blue-400 mt-2">
                        {{ $carrier->name }}
                    </h3>
                </div>

                @if ($carrier->is_active)
                    <span class="px-4 py-2 rounded-full text-sm bg-emerald-500/20 text-emerald-400">
                        Active
                    </span>
                @else
                    <span class="px-4 py-2 rounded-full text-sm bg-red-500/20 text-red-400">
                        Inactive
                    </span>
                @endif

            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-sm text-slate-400">Contact Person</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $carrier->contact_person ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Email Address</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $carrier->email ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Phone Number</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $carrier->phone ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Service Type</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $carrier->service_type ?? 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Registered Date</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $carrier->created_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm text-slate-400">Last Updated</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $carrier->updated_at?->format('d M Y, H:i') ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">
                <h3 class="text-lg font-bold text-slate-100">
                    Related Shipments
                </h3>

                <p class="text-sm text-slate-400 mt-1">
                    Total shipments: {{ $carrier->shipments->count() }}
                </p>
            </div>

            @if ($carrier->shipments->isEmpty())

                <div class="p-10 text-center">
                    <p class="text-slate-200 font-semibold">
                        No shipments associated with this carrier.
                    </p>
                    <p class="text-sm text-slate-500 mt-2">
                        Shipment records will appear here when assigned.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-[#1E293B] text-slate-400 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-4">Shipment Number</th>
                                <th class="px-5 py-4">Cargo Type</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Expected Arrival</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-700/60">

                            @foreach ($carrier->shipments as $shipment)

                                <tr class="text-sm text-slate-300">
                                    <td class="px-5 py-4 font-semibold text-blue-400">
                                        {{ $shipment->shipment_number }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $shipment->cargo_type }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ ucfirst(str_replace('_', ' ', $shipment->current_status)) }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $shipment->expected_arrival_at?->format('d M Y H:i') ?? '-' }}
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
