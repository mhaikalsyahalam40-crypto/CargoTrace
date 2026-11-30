@php
    $role = auth()->user()->role;
    $prefix = match ($role) {
        'admin' => 'admin',
        'logistics_operator' => 'operator',
        'customer' => 'customer',
        default => 'customer',
    };
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp

{{-- MOBILE OVERLAY --}}
<div x-show="mobileMenuOpen"
     x-cloak
     @click="mobileMenuOpen = false"
     class="fixed inset-0 z-40 bg-black/60 lg:hidden"></div>

<aside :class="mobileMenuOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed inset-y-0 left-0 z-50 w-64 flex flex-col bg-[#0B1F44] border-r border-blue-950/60 transition-transform duration-200 ease-in-out shadow-xl">

    {{-- BRAND --}}
    <div class="h-20 flex items-center justify-between px-6 border-b border-white/10 shrink-0">
        <div class="flex items-center">
            <div class="w-10 h-10 rounded-xl bg-[#2563EB] flex items-center justify-center mr-3 shadow-lg shadow-blue-600/30">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 17a2 2 0 104 0m6 0a2 2 0 104 0"/>
                </svg>
            </div>

            <div>
                <h2 class="text-xl font-extrabold tracking-wide text-white">
                    Cargo<span class="text-sky-400">Trace</span>
                </h2>
                <p class="text-[10px] tracking-[2px] text-blue-200/60 uppercase">
                    Logistics Platform
                </p>
            </div>
        </div>

        <button type="button"
                @click="mobileMenuOpen = false"
                aria-label="Close navigation menu"
                class="lg:hidden text-slate-400 hover:text-white p-1">
            ✕
        </button>
    </div>

    {{-- NAVIGATION --}}
    <div class="flex-1 overflow-y-auto px-4 py-5">

        <nav class="space-y-1">

            @if ($role === 'admin')
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6"/></svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.shipments.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.shipments.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Shipments
                </a>

                <a href="{{ route('admin.carriers.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.carriers.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1"/></svg>
                    Carriers
                </a>

                <a href="{{ route('admin.locations.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.locations.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Locations
                </a>

                <a href="{{ route('admin.users.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.users.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    User Management
                </a>

                <a href="{{ route('admin.shipment-exceptions.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.shipment-exceptions.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    Exceptions
                </a>

                <a href="{{ route('admin.notifications.index') }}"
                   class="sidebar-link flex items-center justify-between {{ request()->routeIs('admin.notifications.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <span class="flex items-center gap-3">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        Notifications
                    </span>
                    @if($unreadCount > 0)
                        <span class="bg-rose-500 text-white text-xs font-bold min-w-5 h-5 px-1.5 rounded-full flex items-center justify-center">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.audit-logs.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.audit-logs.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Audit Logs
                </a>

                <a href="{{ route('admin.settings.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.settings.*') ? '!bg-[#2563EB] !text-white !border-transparent shadow-md shadow-blue-600/30' : '' }}">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Settings
                </a>

            @elseif ($role === 'logistics_operator')
                <a href="{{ route('operator.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('operator.dashboard') ? 'sidebar-active' : '' }}">
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="{{ route('operator.shipments.create') }}"
                   class="sidebar-link {{ request()->routeIs('operator.shipments.create') ? 'sidebar-active' : '' }}">
                    <span>＋</span>
                    Create Shipment
                </a>

                <a href="{{ route('operator.shipments.index') }}"
                   class="sidebar-link {{ request()->routeIs('operator.shipments.*') && !request()->routeIs('operator.shipments.create') ? 'sidebar-active' : '' }}">
                    <span>▣</span>
                    Manage Shipments
                </a>

                <a href="{{ route('operator.tracking-events.index') }}"
                   class="sidebar-link {{ request()->routeIs('operator.tracking-events.*') ? 'sidebar-active' : '' }}">
                    <span>⇄</span>
                    Tracking
                </a>

                <a href="{{ route('operator.shipment-exceptions.index') }}"
                   class="sidebar-link {{ request()->routeIs('operator.shipment-exceptions.*') ? 'sidebar-active' : '' }}">
                    <span>⚠</span>
                    Exceptions
                </a>

                <a href="{{ route('operator.notifications.index') }}"
                   class="sidebar-link flex items-center justify-between {{ request()->routeIs('operator.notifications.*') ? 'sidebar-active' : '' }}">
                    <span class="flex items-center gap-3">
                        <span>🔔</span>
                        Notifications
                    </span>
                    @if($unreadCount > 0)
                        <span class="bg-blue-500 text-white text-xs font-bold min-w-5 h-5 px-1.5 rounded-full flex items-center justify-center">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

            @elseif ($role === 'customer')
                <a href="{{ route('customer.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('customer.dashboard') ? 'sidebar-active' : '' }}">
                    <span>▦</span>
                    Dashboard
                </a>

                <a href="{{ route('customer.shipments.index') }}"
                   class="sidebar-link {{ request()->routeIs('customer.shipments.index') ? 'sidebar-active' : '' }}">
                    <span>▣</span>
                    My Shipments
                </a>

                <a href="{{ route('customer.shipments.track') }}"
                   class="sidebar-link {{ request()->routeIs('customer.shipments.track') ? 'sidebar-active' : '' }}">
                    <span>⌖</span>
                    Track Package
                </a>

                <a href="{{ route('customer.tracking-map') }}"
                   class="sidebar-link {{ request()->routeIs('customer.tracking-map') ? 'sidebar-active' : '' }}">
                    <span>🌐</span>
                    Tracking Map
                </a>

                <a href="{{ route('customer.notifications.index') }}"
                   class="sidebar-link flex items-center justify-between {{ request()->routeIs('customer.notifications.*') ? 'sidebar-active' : '' }}">
                    <span class="flex items-center gap-3">
                        <span>🔔</span>
                        Notifications
                    </span>
                    @if($unreadCount > 0)
                        <span class="bg-blue-500 text-white text-xs font-bold min-w-5 h-5 px-1.5 rounded-full flex items-center justify-center">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="sidebar-link {{ request()->routeIs('profile.*') ? 'sidebar-active' : '' }}">
                    <span>♙</span>
                    My Profile
                </a>
            @endif

        </nav>

        {{-- ACCOUNT MENU --}}
        <div class="mt-8 pt-6 border-t border-blue-500/15">
            @if ($role !== 'customer')
                <p class="text-[10px] font-bold uppercase tracking-widest text-blue-300/60 px-3 mb-3">
                    Account
                </p>

                <a href="{{ route('profile.edit') }}"
                   class="sidebar-link {{ request()->routeIs('profile.*') ? 'sidebar-active' : '' }}">
                    <span>♙</span>
                    My Profile
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="sidebar-link w-full text-left hover:text-red-400">
                    <span>⇥</span>
                    Logout
                </button>
            </form>
        </div>

    </div>

    {{-- SIDEBAR FOOTER --}}
    <div class="p-4 border-t border-white/10 shrink-0 space-y-3">
        <a href="{{ route($prefix . '.shipments.index') }}"
           class="block bg-[#132C5C] hover:bg-[#193873] border border-blue-400/20 rounded-2xl p-3.5 transition group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-white leading-snug">Faster Delivery,</p>
                    <p class="text-xs font-semibold text-sky-300">Happier Customers</p>
                </div>
                <span class="w-7 h-7 rounded-full bg-blue-500 group-hover:bg-blue-400 text-white flex items-center justify-center text-xs font-bold transition">→</span>
            </div>
        </a>
        <p class="text-[11px] text-blue-200/50 px-1">CargoTrace v1.0.0</p>
    </div>

</aside>
