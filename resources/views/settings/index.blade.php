<x-app-layout>

    <x-slot name="header">
        <span class="text-slate-100 font-bold">System Settings</span>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold text-slate-100">System Settings</h2>
                <p class="text-sm text-blue-200/70 mt-1">
                    Configure CargoTrace ETA delay thresholds, weather forecast providers, and external API timeouts.
                </p>
            </div>
            <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-blue-500/20 border border-blue-400/30 text-blue-300">
                Environment: {{ strtoupper($settings['app_env']) }}
            </span>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-300 rounded-xl p-4 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.settings.update') }}" class="blue-card p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="border-b border-blue-500/20 pb-4">
                <h3 class="text-lg font-bold text-slate-100">Operational &amp; External API Settings</h3>
                <p class="text-xs text-blue-200/60 mt-1">Changes are saved to runtime configuration and recorded in Audit Logs.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-blue-100 mb-2">
                        ETA Delay Threshold (Hours)
                    </label>
                    <input type="number"
                           step="0.5"
                           min="0"
                           max="168"
                           name="delay_threshold_hours"
                           value="{{ old('delay_threshold_hours', $settings['delay_threshold_hours']) }}"
                           class="form-input"
                           required>
                    <p class="text-xs text-slate-400 mt-1.5">0 = flag any positive delay immediately.</p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-blue-100 mb-2">
                        Weather Provider
                    </label>
                    <select name="weather_provider" class="form-input" required>
                        <option value="open_meteo" @selected(old('weather_provider', $settings['weather_provider']) === 'open_meteo')>
                            Open-Meteo (Free, No API Key)
                        </option>
                        <option value="openweather" @selected(old('weather_provider', $settings['weather_provider']) === 'openweather')>
                            OpenWeatherMap (API Key)
                        </option>
                    </select>
                    <p class="text-xs text-slate-400 mt-1.5">
                        OpenWeather Key: {{ $settings['openweather_configured'] ? 'Configured' : 'Not set' }}
                    </p>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-blue-100 mb-2">
                        External API Timeout (Seconds)
                    </label>
                    <input type="number"
                           min="1"
                           max="30"
                           name="external_timeout_seconds"
                           value="{{ old('external_timeout_seconds', $settings['external_timeout_seconds']) }}"
                           class="form-input"
                           required>
                    <p class="text-xs text-slate-400 mt-1.5">Applies to Weather &amp; Nominatim requests.</p>
                </div>
            </div>

            <div class="flex justify-end pt-4 border-t border-blue-500/20">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-2.5 rounded-xl font-semibold shadow-lg shadow-blue-600/25 transition">
                    Save Settings
                </button>
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="blue-card p-6 space-y-3">
                <h3 class="text-base font-bold text-slate-100">Geocoding Service (Nominatim)</h3>
                <div class="text-sm space-y-2">
                    <div>
                        <span class="text-slate-400 text-xs uppercase">Endpoint URL</span>
                        <p class="text-blue-300 font-mono text-xs break-all mt-0.5">{{ $settings['nominatim_url'] }}</p>
                    </div>
                    <div>
                        <span class="text-slate-400 text-xs uppercase">User-Agent</span>
                        <p class="text-slate-200 font-mono text-xs mt-0.5">{{ $settings['nominatim_user_agent'] }}</p>
                    </div>
                </div>
            </div>

            <div class="blue-card p-6 space-y-3">
                <h3 class="text-base font-bold text-slate-100">Configured Domain Constants</h3>
                <div class="space-y-2 text-xs">
                    <div>
                        <span class="text-slate-400 uppercase">Shipment Lifecycle:</span>
                        <div class="flex flex-wrap gap-1.5 mt-1.5">
                            @foreach ($settings['shipment_statuses'] as $key => $label)
                                <span class="px-2.5 py-1 rounded-full bg-blue-500/20 text-blue-300 border border-blue-400/20">
                                    {{ $label }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                    <div class="pt-2">
                        <span class="text-slate-400 uppercase">Exception Types:</span>
                        <div class="flex flex-wrap gap-1.5 mt-1.5">
                            @foreach ($settings['exception_types'] as $key => $label)
                                <span class="px-2.5 py-1 rounded-full bg-sky-500/15 text-sky-300 border border-sky-400/20">
                                    {{ $label }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-app-layout>
