<x-app-layout>

    <x-slot name="header">
        <span class="font-bold text-slate-100">Location Management</span>
    </x-slot>

    @php
        $isAdmin = auth()->user()->role === 'admin';
        $routePrefix = $isAdmin ? 'admin' : 'operator';
    @endphp

    <div class="space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Location Management
                </h2>
                <p class="text-sm text-slate-400 mt-1">
                    Manage origin and destination locations.
                </p>
            </div>

            @if ($isAdmin)
                <a href="{{ route('admin.locations.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold">
                    + Add New Location
                </a>
            @endif

        </div>

        {{-- NOTIFICATIONS --}}
        @foreach (['success', 'error'] as $type)
            @if (session($type))
                <div class="p-4 rounded-lg border
                    {{ $type === 'success'
                        ? 'bg-emerald-500/10 border-emerald-500/30 text-emerald-400'
                        : 'bg-red-500/10 border-red-500/30 text-red-400' }}">
                    {{ session($type) }}
                </div>
            @endif
        @endforeach

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
                <p class="text-sm text-slate-400">Total Locations</p>
                <h3 class="text-3xl font-bold text-blue-400 mt-3">
                    {{ $stats['total'] }}
                </h3>
            </div>

            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
                <p class="text-sm text-slate-400">Total Cities</p>
                <h3 class="text-3xl font-bold text-emerald-400 mt-3">
                    {{ $stats['cities'] }}
                </h3>
            </div>

            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">
                <p class="text-sm text-slate-400">Total Countries</p>
                <h3 class="text-3xl font-bold text-amber-400 mt-3">
                    {{ $stats['countries'] }}
                </h3>
            </div>

        </div>

        {{-- SEARCH --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

            <form method="GET" action="{{ route($routePrefix . '.locations.index') }}"
                  class="flex flex-col md:flex-row gap-3">

                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search location, city or country..."
                    class="flex-1 bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none"
                >

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg">
                    Search
                </button>

                <a href="{{ route($routePrefix . '.locations.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-lg text-center">
                    Reset
                </a>

            </form>

        </div>

        {{-- LOCATION TABLE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">
                <h3 class="text-lg font-bold text-slate-100">
                    Location Records
                </h3>
                <p class="text-sm text-slate-400 mt-1">
                    Total records: {{ $locations->total() }}
                </p>
            </div>

            @if ($locations->isEmpty())

                <div class="p-12 text-center">
                    <div class="text-4xl text-blue-400 mb-3">⌖</div>
                    <h4 class="text-slate-200 font-semibold">
                        No locations found
                    </h4>
                    <p class="text-sm text-slate-500 mt-2">
                        Add a location to start managing shipment routes.
                    </p>
                </div>

            @else

                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        <thead class="bg-[#1E293B] text-slate-400 text-xs uppercase">
                            <tr>
                                <th class="px-5 py-4">Location Name</th>
                                <th class="px-5 py-4">City</th>
                                <th class="px-5 py-4">Country</th>
                                <th class="px-5 py-4">Address</th>
                                <th class="px-5 py-4">Coordinates</th>
                                <th class="px-5 py-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-700/60">

                            @foreach ($locations as $location)

                                <tr class="text-sm text-slate-300 hover:bg-blue-900/20">

                                    <td class="px-5 py-4 font-semibold text-blue-400">
                                        {{ $location->name }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $location->city }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $location->country }}
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $location->address ?? 'N/A' }}
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($location->latitude !== null && $location->longitude !== null)
                                            {{ $location->latitude }}, {{ $location->longitude }}
                                        @else
                                            N/A
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">

                                            <a href="{{ route($routePrefix . '.locations.show', $location) }}"
                                               class="text-blue-400 hover:text-blue-300">
                                                View
                                            </a>

                                            @if ($isAdmin)
                                                <a href="{{ route('admin.locations.edit', $location) }}"
                                                   class="text-amber-400 hover:text-amber-300">
                                                    Edit
                                                </a>

                                                <form method="POST"
                                                      action="{{ route('admin.locations.destroy', $location) }}"
                                                      onsubmit="return confirm('Delete this location?')">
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

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="p-5 border-t border-slate-700/60">
                    {{ $locations->links() }}
                </div>

            @endif

        </div>

    </div>

</x-app-layout>
