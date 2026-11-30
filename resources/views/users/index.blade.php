<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-100">
            User Management
        </h2>
    </x-slot>

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    User Management
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Manage system users, accounts, and access roles.
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold text-sm">

                + Add New User

            </a>

        </div>


        {{-- ALERTS --}}
        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 p-4 rounded-lg">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg">
                {{ session('error') }}
            </div>
        @endif


        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

            @foreach([
                ['Total Users', $stats['total'], '♙'],
                ['Administrators', $stats['admins'], '♛'],
                ['Logistics Operators', $stats['operators'], '▣'],
                ['Customers', $stats['customers'], '♧'],
            ] as $stat)

                <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                    <div class="flex items-center justify-between">

                        <div>
                            <p class="text-sm text-slate-400">
                                {{ $stat[0] }}
                            </p>

                            <h3 class="text-3xl font-bold text-slate-100 mt-3">
                                {{ $stat[1] }}
                            </h3>
                        </div>

                        <span class="text-3xl text-blue-400">
                            {{ $stat[2] }}
                        </span>

                    </div>

                </div>

            @endforeach

        </div>


        {{-- SEARCH AND FILTER --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

            <form method="GET"
                  action="{{ route('admin.users.index') }}"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>

                    <label class="block text-sm text-slate-300 mb-2">
                        Search Users
                    </label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search name, email, or phone..."
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3 focus:ring-blue-500">

                </div>


                <div>

                    <label class="block text-sm text-slate-300 mb-2">
                        Filter by Role
                    </label>

                    <select name="role"
                            class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

                        <option value="">All Roles</option>

                        <option value="admin"
                            {{ request('role') === 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>

                        <option value="logistics_operator"
                            {{ request('role') === 'logistics_operator' ? 'selected' : '' }}>
                            Logistics Operator
                        </option>

                        <option value="customer"
                            {{ request('role') === 'customer' ? 'selected' : '' }}>
                            Customer
                        </option>

                    </select>

                </div>


                <div class="flex items-end gap-2">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">

                        Search

                    </button>

                    <a href="{{ route('admin.users.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg">

                        Reset

                    </a>

                </div>

            </form>

        </div>


        {{-- USERS TABLE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    System Users
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Manage registered CargoTrace accounts.
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-sm text-left">

                    <thead class="bg-[#111C33] text-slate-400 uppercase text-xs">

                        <tr>
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4">Phone</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Registered</th>
                            <th class="px-6 py-4 text-center">Actions</th>
                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-700/60">

                        @forelse($users as $user)

                            <tr class="hover:bg-slate-800/40 transition">

                                {{-- USER --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center gap-3">

                                        <div class="w-10 h-10 rounded-full bg-blue-600/20 text-blue-400 flex items-center justify-center font-bold">

                                            {{ strtoupper(substr($user->name, 0, 1)) }}

                                        </div>

                                        <div>

                                            <p class="font-semibold text-slate-100">
                                                {{ $user->name }}
                                            </p>

                                            <p class="text-xs text-slate-400">
                                                {{ $user->email }}
                                            </p>

                                        </div>

                                    </div>

                                </td>


                                {{-- PHONE --}}
                                <td class="px-6 py-4 text-slate-300">
                                    {{ $user->phone ?? 'N/A' }}
                                </td>


                                {{-- ROLE --}}
                                <td class="px-6 py-4">

                                    @if($user->role === 'admin')

                                        <span class="px-3 py-1 rounded-full text-xs bg-purple-500/20 text-purple-400">
                                            Administrator
                                        </span>

                                    @elseif($user->role === 'logistics_operator')

                                        <span class="px-3 py-1 rounded-full text-xs bg-blue-500/20 text-blue-400">
                                            Logistics Operator
                                        </span>

                                    @else

                                        <span class="px-3 py-1 rounded-full text-xs bg-emerald-500/20 text-emerald-400">
                                            Customer
                                        </span>

                                    @endif

                                </td>


                                {{-- REGISTERED --}}
                                <td class="px-6 py-4 text-slate-400">

                                    {{ $user->created_at?->format('d M Y') }}

                                </td>


                                {{-- ACTIONS --}}
                                <td class="px-6 py-4">

                                    <div class="flex items-center justify-center gap-3">

                                        <a href="{{ route('admin.users.show', $user) }}"
                                           class="text-blue-400 hover:text-blue-300 font-semibold">
                                            View
                                        </a>

                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="text-amber-400 hover:text-amber-300 font-semibold">
                                            Edit
                                        </a>

                                        @if($user->id !== auth()->id())

                                            <form method="POST"
                                                  action="{{ route('admin.users.destroy', $user) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this user?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="text-red-400 hover:text-red-300 font-semibold">
                                                    Delete
                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5"
                                    class="text-center py-16 text-slate-400">

                                    No users found.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="p-5 border-t border-slate-700/60">

                {{ $users->links() }}

            </div>

        </div>

    </div>

</x-app-layout>
