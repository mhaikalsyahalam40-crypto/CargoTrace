<x-guest-layout>
    <div class="w-full max-w-5xl grid grid-cols-1 lg:grid-cols-12 rounded-3xl overflow-hidden shadow-[0_30px_80px_rgba(2,8,24,0.95)]">

        {{-- LEFT HERO PANEL --}}
        <div class="lg:col-span-6 relative min-h-[280px] lg:min-h-[620px] flex flex-col justify-between p-8 overflow-hidden bg-[#050e1f]">
            <img src="{{ asset('images/login-hero.jpg') }}"
                 alt="CargoTrace Global Logistics"
                 class="absolute inset-0 w-full h-full object-cover opacity-60">

            {{-- Gradient overlay --}}
            <div class="absolute inset-0 bg-gradient-to-br from-[#02060f]/80 via-[#071630]/60 to-[#0a1f45]/70"></div>
            <div class="absolute bottom-0 left-0 right-0 h-2/3 bg-gradient-to-t from-[#040d1c] to-transparent"></div>

            {{-- Top Brand + Language Toggle --}}
            <div class="relative z-10 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-sky-400 flex items-center justify-center shadow-lg shadow-blue-600/50">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M3 7h11v10H3zM14 10h4l3 3v4h-7zM7 17a2 2 0 104 0m6 0a2 2 0 104 0"/>
                        </svg>
                    </div>
                    <div>
                        <span class="text-xl font-extrabold text-white tracking-wide">Cargo<span class="text-sky-400">Trace</span></span>
                        <p class="text-[10px] uppercase tracking-[2px] text-blue-200/60">Global Logistics Platform</p>
                    </div>
                </div>
                <div class="inline-flex bg-white/10 backdrop-blur-sm border border-white/20 rounded-full p-0.5">
                    <button type="button" class="px-2.5 py-1 rounded-full text-[11px] font-bold text-white bg-blue-600 transition" data-lang-btn="en" onclick="setCargoLang('en')">EN</button>
                    <button type="button" class="px-2.5 py-1 rounded-full text-[11px] font-bold text-blue-200 hover:text-white transition" data-lang-btn="id" onclick="setCargoLang('id')">ID</button>
                </div>
            </div>

            {{-- Bottom Content --}}
            <div class="relative z-10 space-y-5">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-sky-500/20 border border-sky-400/30 text-sky-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                    Real-Time Maritime &amp; Air Cargo Tracking
                </span>

                <h2 class="text-3xl font-black text-white leading-tight tracking-tight">
                    Pantau Pengiriman &amp;<br>Prediksi Cuaca Akurat.
                </h2>

                <p class="text-sm text-blue-200/70 leading-relaxed max-w-sm">
                    Kelola rute pelayaran, status kargo, ETA, peta 3D interaktif, dan laporan pengecualian dalam satu platform terpadu.
                </p>

                <div class="grid grid-cols-3 gap-2.5 pt-1">
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-3 text-center">
                        <div class="text-sky-400 text-lg mb-1">🌍</div>
                        <p class="text-sky-300 font-bold text-xs">Peta 3D</p>
                        <p class="text-blue-200/50 text-[10px] mt-0.5">Globe Interaktif</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-3 text-center">
                        <div class="text-sky-400 text-lg mb-1">🌤️</div>
                        <p class="text-sky-300 font-bold text-xs">Cuaca 5 Hari</p>
                        <p class="text-blue-200/50 text-[10px] mt-0.5">Open-Meteo</p>
                    </div>
                    <div class="bg-white/5 backdrop-blur-sm border border-white/10 rounded-2xl p-3 text-center">
                        <div class="text-sky-400 text-lg mb-1">🔐</div>
                        <p class="text-sky-300 font-bold text-xs">3 Role RBAC</p>
                        <p class="text-blue-200/50 text-[10px] mt-0.5">Aman &amp; Cepat</p>
                    </div>
                </div>

                <p class="text-[11px] text-blue-200/40 pt-1">© {{ date('Y') }} CargoTrace. All rights reserved.</p>
            </div>
        </div>

        {{-- RIGHT LOGIN FORM PANEL --}}
        <div class="lg:col-span-6 p-8 sm:p-12 flex flex-col justify-center bg-[#0a1628]">

            <div class="mb-8">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-green-500/15 border border-green-500/30 text-green-400 mb-4">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span>
                    Sistem Aktif
                </div>
                <h2 class="text-2xl font-bold text-white">Selamat Datang Kembali</h2>
                <p class="text-sm text-slate-400 mt-1.5">Masukkan kredensial Anda untuk mengakses dashboard.</p>
            </div>

            {{-- Session Status --}}
            <x-auth-session-status class="mb-4" :status="session('status')" />

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-xl bg-red-500/10 border border-red-500/30 flex items-start gap-3">
                    <svg class="w-4 h-4 text-red-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm text-red-300">{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">
                        Alamat Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/>
                            </svg>
                        </div>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email') }}"
                               required
                               autofocus
                               autocomplete="email"
                               placeholder="nama@perusahaan.com"
                               class="w-full bg-[#060f20] border border-slate-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 text-slate-100 placeholder-slate-600 rounded-xl pl-10 pr-4 py-3 text-sm outline-none transition duration-200">
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                {{-- Password --}}
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-sm font-semibold text-slate-300">
                            Password
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="text-xs text-sky-400 hover:text-sky-300 transition font-medium">
                                Lupa password?
                            </a>
                        @endif
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input id="password"
                               type="password"
                               name="password"
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan password Anda"
                               class="w-full bg-[#060f20] border border-slate-700 focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 text-slate-100 placeholder-slate-600 rounded-xl pl-10 pr-12 py-3 text-sm outline-none transition duration-200">
                        <button type="button"
                                onclick="const p=document.getElementById('password');const i=document.getElementById('eye-icon');if(p.type==='password'){p.type='text';i.innerHTML='<path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21\'/>';}else{p.type='password';i.innerHTML='<path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M15 12a3 3 0 11-6 0 3 3 0 016 0z\'/><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z\'/>';}"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-500 hover:text-slate-300 transition">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center">
                    <input id="remember_me"
                           type="checkbox"
                           name="remember"
                           class="w-4 h-4 rounded bg-[#060f20] border-slate-600 text-sky-500 focus:ring-sky-500/30">
                    <label for="remember_me" class="ms-2.5 text-sm text-slate-400 cursor-pointer">
                        Ingat perangkat ini
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full py-3.5 px-6 rounded-xl bg-gradient-to-r from-blue-600 to-sky-500 hover:from-blue-500 hover:to-sky-400 text-white font-bold text-sm shadow-lg shadow-blue-700/30 transition duration-200 transform active:scale-[0.985] flex items-center justify-center gap-2 mt-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk ke CargoTrace
                </button>
            </form>

            {{-- Demo Credentials (email only, NO auto-fill password) --}}
            <div class="mt-7 pt-6 border-t border-slate-800">
                <p class="text-xs font-semibold uppercase tracking-widest text-slate-500 mb-3">
                    Akun Demo — Klik untuk isi email, masukkan password manual
                </p>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button"
                            onclick="document.getElementById('email').value='admin@cargotrace.test';document.getElementById('password').value='';document.getElementById('password').focus();"
                            class="group px-3 py-2.5 rounded-xl bg-slate-800/60 hover:bg-slate-700/60 border border-slate-700/60 hover:border-sky-500/40 text-left transition duration-200">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                            <p class="text-xs font-bold text-sky-300">Admin</p>
                        </div>
                        <p class="text-[10px] text-slate-500 truncate group-hover:text-slate-400">admin@cargotrace.test</p>
                    </button>
                    <button type="button"
                            onclick="document.getElementById('email').value='operator@cargotrace.test';document.getElementById('password').value='';document.getElementById('password').focus();"
                            class="group px-3 py-2.5 rounded-xl bg-slate-800/60 hover:bg-slate-700/60 border border-slate-700/60 hover:border-sky-500/40 text-left transition duration-200">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-400"></span>
                            <p class="text-xs font-bold text-sky-300">Operator</p>
                        </div>
                        <p class="text-[10px] text-slate-500 truncate group-hover:text-slate-400">operator@cargotrace.test</p>
                    </button>
                    <button type="button"
                            onclick="document.getElementById('email').value='customer1@cargotrace.test';document.getElementById('password').value='';document.getElementById('password').focus();"
                            class="group px-3 py-2.5 rounded-xl bg-slate-800/60 hover:bg-slate-700/60 border border-slate-700/60 hover:border-sky-500/40 text-left transition duration-200">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-orange-400"></span>
                            <p class="text-xs font-bold text-sky-300">Customer</p>
                        </div>
                        <p class="text-[10px] text-slate-500 truncate group-hover:text-slate-400">customer1@cargotrace.test</p>
                    </button>
                </div>
                <p class="text-[10px] text-slate-600 mt-2 text-center">Password untuk semua akun demo: <span class="text-slate-500 font-mono">password</span></p>
            </div>

            @if (Route::has('register'))
                <p class="text-center text-xs text-slate-500 mt-5">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="text-sky-400 hover:text-sky-300 font-semibold transition">
                        Daftar sebagai Customer
                    </a>
                </p>
            @endif
        </div>
    </div>
    <script src="{{ asset('js/i18n.js') }}"></script>
</x-guest-layout>
