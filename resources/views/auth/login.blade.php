<x-guest-layout>
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden bg-[#0E1A36]/95 border border-blue-500/30 shadow-[0_25px_70px_rgba(3,10,30,0.85)]">

        {{-- LEFT HERO IMAGE PANEL --}}
        <div class="lg:col-span-6 relative min-h-[280px] lg:min-h-[600px] flex flex-col justify-between p-8 bg-[#081329] overflow-hidden">
            <img src="{{ asset('images/login-hero.jpg') }}"
                 alt="CargoTrace Global Logistics & Tracking"
                 class="absolute inset-0 w-full h-full object-cover opacity-80">

            <div class="absolute inset-0 bg-gradient-to-t from-[#071124] via-[#071124]/55 to-[#0B1B3B]/40"></div>

            {{-- BRAND TOP --}}
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-blue-500 to-sky-500 flex items-center justify-center shadow-lg shadow-blue-600/40">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 17a2 2 0 104 0m6 0a2 2 0 104 0"/>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-extrabold tracking-wide text-white">
                        Cargo<span class="text-sky-400">Trace</span>
                    </h1>
                    <p class="text-[11px] uppercase tracking-[2px] text-blue-200/80">Global Logistics Platform</p>
                </div>
            </div>

            {{-- HERO TEXT BOTTOM --}}
            <div class="relative z-10 space-y-4 mt-10">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-blue-500/25 border border-blue-400/40 text-sky-200 backdrop-blur-sm">
                    ● Real-Time Maritime &amp; Air Cargo Tracking
                </span>

                <h2 class="text-2xl sm:text-3xl font-extrabold text-white leading-tight">
                    Pantau Pengiriman &amp; Prediksi Cuaca Secara Akurat.
                </h2>

                <p class="text-sm text-blue-100/80 leading-relaxed">
                    Kelola rute pelayaran, status kargo, deteksi keterlambatan ETA, peta pelacakan bulat interaktif, dan laporan pengecualian dalam satu platform terpadu.
                </p>

                <div class="grid grid-cols-3 gap-2 pt-2 text-xs">
                    <div class="bg-blue-950/60 backdrop-blur-md border border-blue-400/25 rounded-xl p-2.5 text-center">
                        <p class="text-sky-300 font-bold">Peta Bulat</p>
                        <p class="text-blue-200/70 mt-0.5">Zoom Daerah</p>
                    </div>
                    <div class="bg-blue-950/60 backdrop-blur-md border border-blue-400/25 rounded-xl p-2.5 text-center">
                        <p class="text-sky-300 font-bold">Cuaca 5 Hari</p>
                        <p class="text-blue-200/70 mt-0.5">Open-Meteo</p>
                    </div>
                    <div class="bg-blue-950/60 backdrop-blur-md border border-blue-400/25 rounded-xl p-2.5 text-center">
                        <p class="text-sky-300 font-bold">3 Role RBAC</p>
                        <p class="text-blue-200/70 mt-0.5">Aman &amp; Cepat</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- RIGHT LOGIN FORM PANEL --}}
        <div class="lg:col-span-6 p-8 sm:p-10 flex flex-col justify-center bg-gradient-to-br from-[#102042] to-[#0B1730]">

            <div class="mb-6">
                <h2 class="text-2xl font-bold text-white">Selamat Datang Kembali</h2>
                <p class="text-sm text-blue-200/70 mt-1">
                    Masuk ke akun CargoTrace Anda untuk melanjutkan.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            @if ($errors->any())
                <div class="mb-4 p-3.5 rounded-xl bg-red-500/15 border border-red-500/35 text-red-300 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-blue-100 mb-2">
                        Email
                    </label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="nama@cargotrace.test"
                           class="w-full bg-[#081226] border border-blue-500/30 focus:border-sky-400 focus:ring-2 focus:ring-sky-500/30 text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 text-sm outline-none transition">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-semibold text-blue-100">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-xs text-sky-400 hover:text-sky-300 transition">
                                Lupa password?
                            </a>
                        @endif
                    </div>

                    <div class="relative">
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="••••••••"
                               class="w-full bg-[#081226] border border-blue-500/30 focus:border-sky-400 focus:ring-2 focus:ring-sky-500/30 text-slate-100 placeholder-slate-500 rounded-xl px-4 py-3 pr-12 text-sm outline-none transition">
                        <button type="button"
                                onclick="const p = document.getElementById('password'); p.type = p.type === 'password' ? 'text' : 'password';"
                                aria-label="Toggle password visibility"
                                class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-blue-300/70 hover:text-sky-300">
                            Lihat
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input id="remember_me"
                               type="checkbox"
                               name="remember"
                               class="rounded bg-[#081226] border-blue-500/40 text-blue-600 focus:ring-blue-500">
                        <span class="ms-2 text-sm text-blue-200/80">Ingat saya</span>
                    </label>
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition transform active:scale-[0.99]">
                    Masuk ke CargoTrace
                </button>
            </form>

            {{-- QUICK DEMO CREDENTIALS --}}
            <div class="mt-6 pt-5 border-t border-blue-500/20">
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-300/80 mb-2.5">
                    Akun Demo (Klik untuk isi otomatis · Password: <span class="text-sky-300">password</span>)
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <button type="button"
                            onclick="fillDemoLogin('admin@cargotrace.test')"
                            class="px-3 py-2 rounded-xl bg-blue-950/70 hover:bg-blue-800/60 border border-blue-500/30 text-left transition">
                        <p class="text-xs font-bold text-sky-300">Admin</p>
                        <p class="text-[10px] text-slate-400 truncate">admin@cargotrace.test</p>
                    </button>
                    <button type="button"
                            onclick="fillDemoLogin('operator@cargotrace.test')"
                            class="px-3 py-2 rounded-xl bg-blue-950/70 hover:bg-blue-800/60 border border-blue-500/30 text-left transition">
                        <p class="text-xs font-bold text-sky-300">Operator</p>
                        <p class="text-[10px] text-slate-400 truncate">operator@cargotrace.test</p>
                    </button>
                    <button type="button"
                            onclick="fillDemoLogin('customer1@cargotrace.test')"
                            class="px-3 py-2 rounded-xl bg-blue-950/70 hover:bg-blue-800/60 border border-blue-500/30 text-left transition">
                        <p class="text-xs font-bold text-sky-300">Customer</p>
                        <p class="text-[10px] text-slate-400 truncate">customer1@cargotrace.test</p>
                    </button>
                </div>
            </div>

            @if (Route::has('register'))
                <p class="text-center text-xs text-blue-200/70 mt-5">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-sky-400 hover:text-sky-300 font-semibold">
                        Daftar sebagai Customer
                    </a>
                </p>
            @endif
        </div>
    </div>

    <script>
        function fillDemoLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</x-guest-layout>
