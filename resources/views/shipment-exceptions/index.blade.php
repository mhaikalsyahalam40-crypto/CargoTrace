<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Shipment Exceptions Management
        </h2>
    </x-slot>

    @php
        $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'operator';
    @endphp

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Shipment Exceptions
                </h2>
                <p class="text-sm text-slate-400 mt-1">
                    Monitor and manage shipment problems and incidents.
                </p>
            </div>

            <a href="{{ route($routePrefix . '.shipment-exceptions.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
                + Report Exception
            </a>
        </div>

        {{-- NOTIFICATIONS --}}
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 rounded-lg p-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg p-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">

            @foreach([
                ['Total Exceptions', $stats['total'], '▤'],
                ['Open', $stats['open'], '◷'],
                ['Investigating', $stats['investigating'], '⌕'],
                ['Resolved', $stats['resolved'], '✓'],
                ['Detected Today', $stats['today'], '◷']
            ] as $stat)

                <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
                    <p class="text-sm text-slate-400">{{ $stat[0] }}</p>
                    <div class="flex justify-between items-center mt-3">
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
                  action="{{ route($routePrefix . '.shipment-exceptions.index') }}"
                  class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search shipment or exception..."
                    class="bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                <select name="severity"
                        class="bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                    <option value="">All Severity</option>
                    @foreach(['low','medium','high','critical'] as $severity)
                        <option value="{{ $severity }}"
                            @selected(request('severity') === $severity)>
                            {{ ucfirst($severity) }}
                        </option>
                    @endforeach

                </select>

                <select name="status"
                        class="bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                    <option value="">All Status</option>
                    @foreach(['open','investigating','resolved','closed'] as $status)
                        <option value="{{ $status }}"
                            @selected(request('status') === $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach

                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                        Search
                    </button>

                    <a href="{{ route($routePrefix . '.shipment-exceptions.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- EXCEPTIONS TABLE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">
                <h3 class="font-bold text-slate-100">
                    Exception Records
                </h3>
                <p class="text-xs text-slate-400 mt-1">
                    List of recorded shipment incidents.
                </p>
            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-[#0B1220] text-slate-400 uppercase text-xs">
                        <tr>
                            <th class="px-5 py-4">Shipment</th>
                            <th class="px-5 py-4">Exception Type</th>
                            <th class="px-5 py-4">Severity</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Detected At</th>
                            <th class="px-5 py-4">Reported By</th>
                            <th class="px-5 py-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-700/60">

                        @forelse($exceptions as $exception)

                            <tr class="hover:bg-[#1e3a5f]/40">

                                <td class="px-5 py-4">
                                    <span class="font-semibold text-blue-400">
                                        {{ $exception->shipment->shipment_number ?? 'N/A' }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-200">
                                    {{ ucfirst(str_replace('_', ' ', $exception->exception_type)) }}
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $severityColors = [
                                            'low' => 'bg-slate-500/20 text-slate-300',
                                            'medium' => 'bg-blue-500/20 text-blue-400',
                                            'high' => 'bg-amber-500/20 text-amber-400',
                                            'critical' => 'bg-red-500/20 text-red-400',
                                        ];
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $severityColors[$exception->severity] ?? 'bg-slate-500/20 text-slate-300' }}">
                                        {{ ucfirst($exception->severity) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @php
                                        $statusColors = [
                                            'open' => 'bg-red-500/20 text-red-400',
                                            'investigating' => 'bg-amber-500/20 text-amber-400',
                                            'resolved' => 'bg-emerald-500/20 text-emerald-400',
                                            'closed' => 'bg-slate-500/20 text-slate-300',
                                        ];
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$exception->status] ?? 'bg-slate-500/20 text-slate-300' }}">
                                        {{ ucfirst($exception->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-4 text-slate-300 whitespace-nowrap">
                                    {{ $exception->detected_at?->format('d M Y, H:i') ?? '-' }}
                                </td>

                                <td class="px-5 py-4 text-slate-300">
                                    {{ $exception->reporter->name ?? 'System' }}
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex gap-3">

                                        <a href="{{ route($routePrefix . '.shipment-exceptions.show', $exception) }}"
                                           class="text-blue-400 hover:text-blue-300">
                                            View
                                        </a>

                                        <a href="{{ route($routePrefix . '.shipment-exceptions.edit', $exception) }}"
                                           class="text-amber-400 hover:text-amber-300">
                                            Edit
                                        </a>

                                        @if (auth()->user()->role === 'admin')
                                            <form method="POST"
                                                  action="{{ route('admin.shipment-exceptions.destroy', $exception) }}"
                                                  onsubmit="return confirm('Delete this exception?')">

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
                                    No shipment exceptions found.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            <div class="p-5 border-t border-slate-700/60">
                {{ $exceptions->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
