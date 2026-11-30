<?php

namespace App\Providers;

use App\Models\AuditLog;
use App\Models\Carrier;
use App\Models\Location;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Models\TrackingEvent;
use App\Models\User;
use App\Observers\AuditLogObserver;
use App\Policies\AuditLogPolicy;
use App\Policies\CarrierPolicy;
use App\Policies\LocationPolicy;
use App\Policies\ShipmentExceptionPolicy;
use App\Policies\ShipmentPolicy;
use App\Policies\TrackingEventPolicy;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        Shipment::observe(AuditLogObserver::class);
        Carrier::observe(AuditLogObserver::class);
        Location::observe(AuditLogObserver::class);
        TrackingEvent::observe(AuditLogObserver::class);
        ShipmentException::observe(AuditLogObserver::class);
        User::observe(AuditLogObserver::class);

        Gate::policy(Shipment::class, ShipmentPolicy::class);
        Gate::policy(TrackingEvent::class, TrackingEventPolicy::class);
        Gate::policy(ShipmentException::class, ShipmentExceptionPolicy::class);
        Gate::policy(Carrier::class, CarrierPolicy::class);
        Gate::policy(Location::class, LocationPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(AuditLog::class, AuditLogPolicy::class);
    }
}
