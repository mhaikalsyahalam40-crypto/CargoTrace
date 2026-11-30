<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-100">
            User Details
        </h2>
    </x-slot>

    <div class="space-y-6">

        {{-- PAGE HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    User Details
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    View account information and user activity.
                </p>
            </div>

            <div class="flex gap-3">

                <a href="{{ route('admin.users.index') }}"
                   class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg font-semibold">
                    Back
                </a>

                <a href="{{ route('admin.users.edit', $user) }}"
                   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg font-semibold">
                    Edit User
                </a>

            </div>

        </div>


        {{-- USER PROFILE --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5">

                <div class="w-20 h-20 rounded-2xl bg-blue-600/20 text-blue-400 flex items-center justify-center text-3xl font-bold">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

                <div class="text-center sm:text-left flex-1">

                    <h3 class="text-2xl font-bold text-slate-100">
                        {{ $user->name }}
                    </h3>

                    <p class="text-slate-400 mt-1">
                        {{ $user->email }}
                    </p>

                    <div class="mt-3">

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

                    </div>

                </div>

                <div class="text-center sm:text-right">

                    <p class="text-xs text-slate-400">
                        USER ID
                    </p>

                    <p class="text-xl font-bold text-slate-100 mt-1">
                        #{{ $user->id }}
                    </p>

                </div>

            </div>

        </div>


        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Total Shipments
                </p>

                <h3 class="text-3xl font-bold text-slate-100 mt-3">
                    {{ $user->shipments_count }}
                </h3>

            </div>


            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Tracking Events
                </p>

                <h3 class="text-3xl font-bold text-slate-100 mt-3">
                    {{ $user->tracking_events_count }}
                </h3>

            </div>


            <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-5">

                <p class="text-sm text-slate-400">
                    Audit Logs
                </p>

                <h3 class="text-3xl font-bold text-slate-100 mt-3">
                    {{ $user->audit_logs_count }}
                </h3>

            </div>

        </div>


        {{-- ACCOUNT INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    Account Information
                </h3>

            </div>


            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Full Name
                    </p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $user->name }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Email Address
                    </p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $user->email }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Phone Number
                    </p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $user->phone ?? 'Not provided' }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        User Role
                    </p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Registration Date
                    </p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $user->created_at?->format('d F Y, H:i') }}
                    </p>

                </div>


                <div>

                    <p class="text-xs text-slate-400 uppercase tracking-wider">
                        Last Updated
                    </p>

                    <p class="text-slate-100 font-medium mt-2">
                        {{ $user->updated_at?->format('d F Y, H:i') }}
                    </p>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
