<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'CargoTrace') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-[#071124] via-[#0B1730] to-[#081329] text-slate-200 min-h-screen">
        @if (request()->routeIs('login'))
            <div class="min-h-screen flex items-center justify-center p-4 sm:p-6 lg:p-10">
                {{ $slot }}
            </div>
        @else
            <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
                <div>
                    <a href="/" class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-500 to-sky-600 flex items-center justify-center shadow-lg shadow-blue-600/30">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 17a2 2 0 104 0m6 0a2 2 0 104 0"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-extrabold tracking-wide text-slate-100">
                            Cargo<span class="text-blue-400">Trace</span>
                        </span>
                    </a>
                </div>

                <div class="w-full sm:max-w-md mt-6 px-6 py-6 bg-[#111C33] border border-blue-500/25 shadow-2xl shadow-blue-950/60 overflow-hidden rounded-2xl">
                    {{ $slot }}
                </div>
            </div>
        @endif
    </body>
</html>
