<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        if (app()->environment('production') || (bool) config('app.force_https')) {
            URL::forceScheme('https');
        }

        Inertia::share('flash', function () {
            return [
                'success' => session()->get('success'),
                'error' => session()->get('error'),
            ];
        });
    }
}
