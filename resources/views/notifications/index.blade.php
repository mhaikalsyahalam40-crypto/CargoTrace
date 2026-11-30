<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-900">
            Notification Center
        </h2>
    </x-slot>

    @php
        $routePrefix = match (auth()->user()->role) {
            'admin' => 'admin',
            'logistics_operator' => 'operator',
            default => 'customer',
        };
    @endphp

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Notifications
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Stay updated with your shipment activities.
                </p>
            </div>

            @if($stats['unread'] > 0)
                <form method="POST"
                      action="{{ route($routePrefix . '.notifications.read-all') }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">

                        Mark All as Read

                    </button>

                </form>
            @endif

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-lg p-4">
                {{ session('success') }}
            </div>
        @endif


        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            @foreach([
                ['Total Notifications', $stats['total'], '▤'],
                ['Unread Notifications', $stats['unread'], '●'],
                ['Read Notifications', $stats['read'], '✓'],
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


        {{-- NOTIFICATION LIST --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    Recent Notifications
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Your latest shipment updates.
                </p>

            </div>


            <div class="divide-y divide-slate-700/60">

                @forelse($notifications as $notification)

                    @php
                        $data = $notification->data;

                        $isUnread = is_null($notification->read_at);
                    @endphp

                    <div class="p-5 flex flex-col md:flex-row md:items-center gap-4
                        {{ $isUnread ? 'bg-blue-500/5' : '' }}">

                        {{-- ICON --}}
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0
                            {{ $isUnread ? 'bg-blue-500/20 text-blue-400' : 'bg-slate-700 text-slate-400' }}">

                            <span class="text-xl">⇄</span>

                        </div>


                        {{-- CONTENT --}}
                        <div class="flex-1 min-w-0">

                            <div class="flex flex-wrap items-center gap-2">

                                <h4 class="font-bold text-slate-100">
                                    {{ $data['title'] ?? 'Notification' }}
                                </h4>

                                @if($isUnread)
                                    <span class="px-2 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400">
                                        New
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded-full text-xs bg-slate-500/20 text-slate-400">
                                        Read
                                    </span>
                                @endif

                            </div>

                            <p class="text-sm text-slate-300 mt-2">
                                {{ $data['message'] ?? 'No notification details.' }}
                            </p>

                            @if(!empty($data['shipment_number']))
                                <p class="text-xs text-blue-400 mt-2">
                                    Shipment: {{ $data['shipment_number'] }}
                                </p>
                            @endif

                            <p class="text-xs text-slate-500 mt-2">
                                {{ $notification->created_at?->format('d M Y, H:i') }}
                            </p>

                        </div>


                        {{-- ACTIONS --}}
                        <div class="flex items-center gap-4 shrink-0">

                            <a href="{{ route($routePrefix . '.notifications.show', $notification->id) }}"
                               class="text-blue-400 hover:text-blue-300 text-sm font-semibold">

                                View

                            </a>

                            @if($isUnread)

                                <form method="POST"
                                      action="{{ route($routePrefix . '.notifications.read', $notification->id) }}">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                        class="text-emerald-400 hover:text-emerald-300 text-sm">

                                        Mark Read

                                    </button>

                                </form>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="text-center py-16">

                        <div class="text-4xl text-slate-600 mb-4">
                            ♧
                        </div>

                        <h3 class="text-lg font-bold text-slate-200">
                            No Notifications Yet
                        </h3>

                        <p class="text-sm text-slate-400 mt-2">
                            Shipment updates will appear here.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- PAGINATION --}}
            @if($notifications->hasPages())

                <div class="p-5 border-t border-slate-700/60">
                    {{ $notifications->links() }}
                </div>

            @endif

        </div>

    </div>

</x-app-layout>
