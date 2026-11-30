<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingsController extends Controller
{
    private const SETTINGS_FILE = 'cargotrace_settings.json';

    /**
     * Display CargoTrace system settings for administrators.
     */
    public function index(): View
    {
        $saved = $this->readSavedSettings();

        $settings = [
            'app_name' => config('app.name', 'CargoTrace'),
            'app_env' => config('app.env', 'local'),
            'delay_threshold_hours' => $saved['delay_threshold_hours'] ?? config('cargotrace.delay_threshold_hours', 0),
            'weather_provider' => $saved['weather_provider'] ?? config('cargotrace.external.weather_provider', 'open_meteo'),
            'external_timeout_seconds' => $saved['external_timeout_seconds'] ?? config('cargotrace.external.timeout_seconds', 5),
            'nominatim_url' => config('cargotrace.external.nominatim_url'),
            'nominatim_user_agent' => config('cargotrace.external.nominatim_user_agent'),
            'openweather_configured' => !empty(config('cargotrace.external.openweather_api_key')),
            'shipment_statuses' => config('cargotrace.shipment_statuses', []),
            'exception_types' => config('cargotrace.exception_types', []),
        ];

        return view('settings.index', compact('settings'));
    }

    /**
     * Save runtime CargoTrace settings overrides without modifying .env.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delay_threshold_hours' => ['required', 'numeric', 'min:0', 'max:168'],
            'weather_provider' => ['required', 'in:open_meteo,openweather'],
            'external_timeout_seconds' => ['required', 'integer', 'min:1', 'max:30'],
        ]);

        Storage::disk('local')->put(
            self::SETTINGS_FILE,
            json_encode($validated, JSON_PRETTY_PRINT)
        );

        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated_settings',
            'auditable_type' => 'SystemSettings',
            'auditable_id' => 0,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'System settings updated successfully.');
    }

    private function readSavedSettings(): array
    {
        if (!Storage::disk('local')->exists(self::SETTINGS_FILE)) {
            return [];
        }

        $decoded = json_decode((string) Storage::disk('local')->get(self::SETTINGS_FILE), true);

        return is_array($decoded) ? $decoded : [];
    }
}
