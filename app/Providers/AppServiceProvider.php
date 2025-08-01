<?php

namespace App\Providers;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // if (config('services.shipstation.webhook_url')) {
        //     $shipStationService = new \App\Service\ShipStationService();
        //     $shipStationService->registerWebhook(config('services.shipstation.webhook_url'));
        // }
        Inertia::share([
            'currentRouteName' => fn () => Route::currentRouteName(),
            'auth' => fn () => [
            'user' => Auth::user() ? [
                'id' => Auth::user()->id,
                'name' => Auth::user()->name ?? '',
                'email' => Auth::user()->email ?? '',
                'type' => Auth::user()->type ?? '', // Include the user type
            ] : null,
        ],
        ]);
        Vite::prefetch(concurrency: 3);
    }
}
