<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Audit Logs Management
        </h2>
    </x-slot>

    <div class="space-y-6">

        {{-- HEADER --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-100">
                Audit Logs
            </h2>
            <p class="text-sm text-slate-400 mt-1">
                Monitor and review all activities performed within CargoTrace.
            </p>
        </div>

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5">

            @foreach([
                ['Total Activities', $stats['total'], '▤'],
                ['Activities Today', $stats['today'], '◷'],
                ['Created', $stats['creates'], '+'],
                ['Updated', $stats['updates'], '↻'],
                ['Deleted', $stats['deletes'], '×']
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
                  action="{{ route('admin.audit-logs.index') }}"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search user, action, or module..."
                    class="bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                <select
                    name="action"
                    class="bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                    <option value="">All Activities</option>

                    <option value="created" @selected(request('action') === 'created')>
                        Created
                    </option>

                    <option value="updated" @selected(request('action') === 'updated')>
                        Updated
                    </option>

                    <option value="deleted" @selected(request('action') === 'deleted')>
                        Deleted
                    </option>

                </select>

                <div class="flex gap-2">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
                        Search
                    </button>

                    <a href="{{ route('admin.audit-logs.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg">
                        Reset
                    </a>

                </div>

            </form>

        </div>


        {{-- AUDIT LOG TABLE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    Activity History
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Complete records of system activities.
                </p>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-[#0B1220] text-slate-400 uppercase text-xs">

                        <tr>
                            <th class="px-5 py-4">User</th>
                            <th class="px-5 py-4">Action</th>
                            <th class="px-5 py-4">Module</th>
                            <th class="px-5 py-4">IP Address</th>
                            <th class="px-5 py-4">Date & Time</th>
                            <th class="px-5 py-4">Action</th>
                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-700/60">

                        @forelse($auditLogs as $log)

                            <tr class="hover:bg-[#1e3a5f]/40">

                                {{-- USER --}}
                                <td class="px-5 py-4">

                                    <p class="font-semibold text-slate-100">
                                        {{ $log->user?->name ?? 'System / Deleted User' }}
                                    </p>

                                    <p class="text-xs text-slate-400 mt-1">
                                        User ID: {{ $log->user_id ?? '-' }}
                                    </p>

                                </td>


                                {{-- ACTION --}}
                                <td class="px-5 py-4">

                                    @php
                                        $actionColors = [
                                            'created' => 'bg-emerald-500/20 text-emerald-400',
                                            'updated' => 'bg-blue-500/20 text-blue-400',
                                            'deleted' => 'bg-red-500/20 text-red-400',
                                        ];

                                        $action = strtolower($log->action);
                                        $actionKey = str_contains($action, 'created') ? 'created'
                                            : (str_contains($action, 'updated') ? 'updated'
                                            : (str_contains($action, 'deleted') ? 'deleted' : 'other'));
                                    @endphp

                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        {{ $actionColors[$actionKey] ?? 'bg-slate-500/20 text-slate-300' }}">

                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}

                                    </span>

                                </td>


                                {{-- MODULE --}}
                                <td class="px-5 py-4 text-slate-300">

                                    {{ class_basename($log->entity_type) }}

                                    <p class="text-xs text-slate-500 mt-1">
                                        ID: {{ $log->entity_id ?? '-' }}
                                    </p>

                                </td>


                                {{-- IP ADDRESS --}}
                                <td class="px-5 py-4 text-slate-300">
                                    {{ $log->ip_address ?? '-' }}
                                </td>


                                {{-- DATE --}}
                                <td class="px-5 py-4 text-slate-300 whitespace-nowrap">

                                    {{ $log->created_at?->format('d M Y, H:i') ?? '-' }}

                                </td>


                                {{-- DETAIL --}}
                                <td class="px-5 py-4">

                                    <a href="{{ route('admin.audit-logs.show', $log) }}"
                                       class="text-blue-400 hover:text-blue-300 font-semibold">

                                        View Details

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center py-12 text-slate-400">

                                    <div class="text-4xl mb-3">◷</div>

                                    <p class="font-semibold text-slate-300">
                                        No Audit Logs Found
                                    </p>

                                    <p class="text-xs mt-2">
                                        System activity records will appear here.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="p-5 border-t border-slate-700/60">
                {{ $auditLogs->links() }}
            </div>

        </div>

    </div>

</x-app-layout>
