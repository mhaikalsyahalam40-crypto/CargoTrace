<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Notification Details
        </h2>
    </x-slot>

    @php
        $data = $notification->data;
        $routePrefix = match (auth()->user()->role) {
            'admin' => 'admin',
            'logistics_operator' => 'operator',
            default => 'customer',
        };
    @endphp

    <div class="max-w-4xl space-y-6">

        {{-- HEADER --}}
        <div class="flex items-center justify-between">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Notification Details
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    View your shipment notification.
                </p>
            </div>

            <a href="{{ route($routePrefix . '.notifications.index') }}"
               class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg">

                Back

            </a>

        </div>


        {{-- NOTIFICATION CARD --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 rounded-xl bg-blue-500/20 flex items-center justify-center text-blue-400 text-2xl">
                        ⇄
                    </div>

                    <div>

                        <h3 class="text-xl font-bold text-slate-100">
                            {{ $data['title'] ?? 'Notification' }}
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            {{ $notification->created_at?->format('d F Y, H:i:s') }}
                        </p>

                    </div>

                </div>

            </div>


            <div class="p-6 space-y-6">

                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Message
                    </p>

                    <p class="text-slate-200 leading-relaxed mt-2">
                        {{ $data['message'] ?? 'No notification details.' }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Shipment Number
                    </p>

                    <p class="text-blue-400 font-bold mt-2">
                        {{ $data['shipment_number'] ?? 'N/A' }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Current Status
                    </p>

                    <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/20 text-blue-400">

                        {{ ucfirst(str_replace('_', ' ', $data['status'] ?? 'unknown')) }}

                    </span>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Notification Status
                    </p>

                    <p class="text-slate-200 mt-2">
                        {{ $notification->read_at ? 'Read' : 'Unread' }}
                    </p>

                </div>


                {{-- SHIPMENT LINK --}}
                @if(!empty($data['shipment_id']))

                    <a href="{{ route($routePrefix . '.shipments.show', $data['shipment_id']) }}"
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">

                        View Shipment Details

                    </a>

                @endif

            </div>

        </div>

    </div>

</x-app-layout>
