<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    // register any application services
    public function register(): void
    {
        //
    }

    // bootstrap services, force https, set pagination, register observers
    public function boot(): void
    {
        // Force HTTPS in production behind a proxy (Render, Railway, etc.)
        if (config('app.env') === 'production' || env('FORCE_HTTPS') === 'true') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Use Bootstrap 5 pagination
        \Illuminate\Pagination\Paginator::useBootstrapFive();
        
        // Register observers for billing automation
        \App\Models\Booking::observe(\App\Observers\BookingObserver::class);
        \App\Models\ServiceRequest::observe(\App\Observers\ServiceRequestObserver::class);
        \App\Models\Bill::observe(\App\Observers\BillObserver::class);

        // Explicit route model binding — {service} resolves to Catalog
        \Illuminate\Support\Facades\Route::model('service', \App\Models\Catalog::class);
    }
}
