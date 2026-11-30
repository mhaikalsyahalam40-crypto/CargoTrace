<x-app-layout>

    {{-- PAGE HEADER --}}
    <x-slot name="header">
        <span class="text-slate-100 font-bold">
            Carrier Management
        </span>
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
                    Carrier Management
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Manage logistics companies and carrier information.
                </p>
            </div>

            @if ($isAdmin)
                <a href="{{ route('admin.carriers.create') }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg text-sm font-semibold transition">
                    + Add New Carrier
                </a>
            @endif

        </div>


        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-lg">
                {{ session('success') }}
            </div>
        @endif


        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            {{-- TOTAL CARRIERS --}}
            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Total Carriers
                </p>

                <h3 class="text-3xl font-bold text-blue-400 mt-3">
                    {{ $stats['total'] }}
                </h3>

                <p class="text-xs text-slate-500 mt-2">
                    All registered carriers
                </p>

            </div>


            {{-- ACTIVE CARRIERS --}}
            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Active Carriers
                </p>

                <h3 class="text-3xl font-bold text-emerald-400 mt-3">
                    {{ $stats['active'] }}
                </h3>

                <p class="text-xs text-slate-500 mt-2">
                    Currently active carriers
                </p>

            </div>


            {{-- INACTIVE CARRIERS --}}
            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Inactive Carriers
                </p>

                <h3 class="text-3xl font-bold text-red-400 mt-3">
                    {{ $stats['inactive'] }}
                </h3>

                <p class="text-xs text-slate-500 mt-2">
                    Currently inactive carriers
                </p>

            </div>

        </div>


        {{-- SEARCH AND FILTER --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

            <form method="GET"
                  action="{{ route($routePrefix . '.carriers.index') }}"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">

                {{-- SEARCH INPUT --}}
                <div class="md:col-span-2">

                    <label class="block text-sm text-slate-300 mb-2">
                        Search Carrier
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search company, contact or email..."
                        class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none"
                    >

                </div>


                {{-- STATUS FILTER --}}
                <div>

                    <label class="block text-sm text-slate-300 mb-2">
                        Status
                    </label>

                    <select
                        name="status"
                        class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none"
                    >

                        <option value="">
                            All Statuses
                        </option>

                        <option value="active"
                            @selected(request('status') === 'active')>
                            Active
                        </option>

                        <option value="inactive"
                            @selected(request('status') === 'inactive')>
                            Inactive
                        </option>

                    </select>

                </div>


                {{-- BUTTONS --}}
                <div class="md:col-span-3 flex gap-3">

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg text-sm font-semibold transition"
                    >
                        Search
                    </button>

                    <a
                        href="{{ route($routePrefix . '.carriers.index') }}"
                        class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-2 rounded-lg text-sm transition"
                    >
                        Reset
                    </a>

                </div>

            </form>

        </div>


        {{-- CARRIER TABLE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            {{-- TABLE HEADER --}}
            <div class="p-5 border-b border-slate-700/60">

                <h3 class="text-lg font-bold text-slate-100">
                    Carrier Records
                </h3>

                <p class="text-sm text-slate-400 mt-1">
                    Total records: {{ $carriers->total() }}
                </p>

            </div>


            {{-- EMPTY STATE --}}
            @if ($carriers->isEmpty())

                <div class="p-12 text-center">

                    <div class="text-4xl text-blue-400 mb-3">
                        ▤
                    </div>

                    <h4 class="text-slate-200 font-semibold">
                        No carriers found
                    </h4>

                    <p class="text-sm text-slate-500 mt-2">
                        Add a carrier to start managing logistics companies.
                    </p>

                </div>

            @else

                {{-- TABLE CONTENT --}}
                <div class="overflow-x-auto">

                    <table class="w-full text-left">

                        {{-- TABLE HEAD --}}
                        <thead class="bg-[#1E293B] text-slate-400 text-xs uppercase">

                            <tr>
                                <th class="px-5 py-4">Company</th>
                                <th class="px-5 py-4">Contact Person</th>
                                <th class="px-5 py-4">Email</th>
                                <th class="px-5 py-4">Phone</th>
                                <th class="px-5 py-4">Service Type</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4">Actions</th>
                            </tr>

                        </thead>


                        {{-- TABLE BODY --}}
                        <tbody class="divide-y divide-slate-700/60">

                            @foreach ($carriers as $carrier)

                                <tr class="text-sm text-slate-300 hover:bg-blue-900/20 transition">

                                    {{-- COMPANY --}}
                                    <td class="px-5 py-4 font-semibold text-blue-400">
                                        {{ $carrier->name }}
                                    </td>


                                    {{-- CONTACT PERSON --}}
                                    <td class="px-5 py-4">
                                        {{ $carrier->contact_person ?? 'N/A' }}
                                    </td>


                                    {{-- EMAIL --}}
                                    <td class="px-5 py-4">
                                        {{ $carrier->email ?? 'N/A' }}
                                    </td>


                                    {{-- PHONE --}}
                                    <td class="px-5 py-4">
                                        {{ $carrier->phone ?? 'N/A' }}
                                    </td>


                                    {{-- SERVICE TYPE --}}
                                    <td class="px-5 py-4">
                                        {{ $carrier->service_type ?? 'N/A' }}
                                    </td>


                                    {{-- STATUS --}}
                                    <td class="px-5 py-4">

                                        @if ($carrier->is_active)

                                            <span class="px-3 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-400">
                                                Active
                                            </span>

                                        @else

                                            <span class="px-3 py-1 rounded-full text-xs bg-red-500/20 text-red-400">
                                                Inactive
                                            </span>

                                        @endif

                                    </td>


                                    {{-- ACTIONS --}}
                                    <td class="px-5 py-4">

                                        <div class="flex items-center gap-3">

                                            {{-- VIEW --}}
                                            <a
                                                href="{{ route($routePrefix . '.carriers.show', $carrier) }}"
                                                class="text-blue-400 hover:text-blue-300"
                                            >
                                                View
                                            </a>

                                            @if ($isAdmin)
                                                {{-- EDIT --}}
                                                <a
                                                    href="{{ route('admin.carriers.edit', $carrier) }}"
                                                    class="text-amber-400 hover:text-amber-300"
                                                >
                                                    Edit
                                                </a>


                                                {{-- DELETE --}}
                                                <form
                                                    method="POST"
                                                    action="{{ route('admin.carriers.destroy', $carrier) }}"
                                                    onsubmit="return confirm('Are you sure you want to delete this carrier?')"
                                                >

                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="text-red-400 hover:text-red-300"
                                                    >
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


                {{-- PAGINATION --}}
                <div class="p-5 border-t border-slate-700/60">

                    {{ $carriers->links() }}

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
