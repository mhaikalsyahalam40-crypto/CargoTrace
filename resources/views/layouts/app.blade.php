<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'CargoTrace') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .lang-btn-blue { padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; color: #64748B; transition: all 0.15s; }
        .lang-btn-blue.active { background: #2563EB; color: #FFFFFF; }
        @media print {
            @page { size: A4 landscape; margin: 12mm; }
            aside, header, footer, button, nav[aria-label="Pagination Navigation"], .no-print { display: none !important; }
            .lg\:ml-64 { margin-left: 0 !important; }
            body, main, .light-workspace { background: #FFFFFF !important; color: #0F172A !important; padding: 0 !important; }
            .bg-\[\#172554\], .bg-white { background: #FFFFFF !important; border: 1px solid #CBD5E1 !important; box-shadow: none !important; color: #0F172A !important; }
            .text-slate-100, .text-slate-200, .text-slate-300, .text-slate-400 { color: #0F172A !important; }
            table { width: 100% !important; border-collapse: collapse !important; font-size: 11px !important; }
            th, td { border: 1px solid #CBD5E1 !important; padding: 6px 8px !important; color: #0F172A !important; }
            thead { background: #F1F5F9 !important; }
        }
    </style>
</head>

<body class="font-sans antialiased bg-[#F4F7FB] text-slate-800" x-data="{ mobileMenuOpen: false }">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('layouts.navigation')

        {{-- MAIN CONTENT --}}
        <div class="flex-1 min-w-0 lg:ml-64 flex flex-col">

            @php
                $navRole = Auth::user()->role;
                $navPrefix = match ($navRole) {
                    'admin' => 'admin',
                    'logistics_operator' => 'operator',
                    default => 'customer',
                };
                $searchAction = $navRole === 'customer'
                    ? route('customer.shipments.track')
                    : route($navPrefix . '.shipments.index');
                $searchParam = $navRole === 'customer' ? 'shipment_number' : 'search';
                $headerUnread = Auth::user()->unreadNotifications()->count();
            @endphp

            {{-- TOP NAVBAR --}}
            <header class="h-20 bg-white border-b border-slate-200/80 flex items-center justify-between gap-4 px-5 lg:px-8 shrink-0">

                <div class="flex items-center gap-3 flex-1 max-w-xl">
                    <button type="button"
                            @click="mobileMenuOpen = true"
                            aria-label="Open navigation menu"
                            class="lg:hidden p-2 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 hover:bg-blue-100">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <form method="GET" action="{{ $searchAction }}" class="hidden sm:flex items-center w-full max-w-md relative">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
                        </svg>
                        <input type="text"
                               name="{{ $searchParam }}"
                               value="{{ request($searchParam) }}"
                               placeholder="Search tracking number... (e.g. CT-20261120-DEMO01)"
                               class="w-full bg-slate-50 border border-slate-200 focus:border-blue-500 focus:bg-white rounded-xl pl-10 pr-4 py-2 text-sm text-slate-700 placeholder-slate-400 outline-none transition">
                    </form>

                    <div class="sm:hidden">
                        <h1 class="text-base font-bold text-slate-900">{{ $header ?? 'Dashboard' }}</h1>
                    </div>
                </div>

                <div class="flex items-center gap-3 sm:gap-4">
                    <div class="inline-flex bg-slate-100 border border-slate-200 rounded-full p-0.5">
                        <button type="button" class="lang-btn-blue active" data-lang-btn="en" onclick="setCargoLang('en')">EN</button>
                        <button type="button" class="lang-btn-blue" data-lang-btn="id" onclick="setCargoLang('id')">ID</button>
                    </div>
                    <a href="{{ route($navPrefix . '.notifications.index') }}"
                       class="relative p-2.5 rounded-xl bg-slate-50 hover:bg-blue-50 border border-slate-200 text-slate-600 hover:text-blue-600 transition"
                       aria-label="Notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                        </svg>
                        @if ($headerUnread > 0)
                            <span class="absolute -top-1 -right-1 bg-rose-500 text-white text-[10px] font-bold min-w-[18px] h-[18px] px-1 rounded-full flex items-center justify-center">
                                {{ $headerUnread > 9 ? '9+' : $headerUnread }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 pl-2 pr-3 py-1.5 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200 transition">
                        <div class="w-9 h-9 rounded-full bg-[#0F2A56] flex items-center justify-center font-bold text-white text-sm">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                        <div class="hidden sm:block text-left">
                            <p class="text-sm font-semibold text-slate-900 leading-tight">
                                {{ Auth::user()->name }}
                            </p>
                            <p class="text-[11px] text-slate-500 capitalize">
                                {{ str_replace('_', ' ', Auth::user()->role) }}
                            </p>
                        </div>
                    </a>
                </div>
            </header>

            {{-- PAGE CONTENT --}}
            <main class="flex-1 p-5 lg:p-8 light-workspace">

                @if (session('success'))
                    <div class="mb-5 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-5 p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                {{ $slot }}

            </main>

            {{-- FOOTER --}}
            <footer class="px-8 py-5 border-t border-blue-100 bg-white/60 text-center text-xs text-slate-500">
                © {{ date('Y') }} CargoTrace. All rights reserved.
            </footer>

        </div>
    </div>

    <script src="{{ asset('js/i18n.js') }}"></script>
    @stack('scripts')
</body>
</html>
