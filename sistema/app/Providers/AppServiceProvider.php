<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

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
        // Force HTTPS on Hostinger production when APP_URL uses https://
        $appUrl = (string) config('app.url');
        if ($this->app->isProduction() && str_starts_with($appUrl, 'https://')) {
            URL::forceScheme('https');
        }
    }
}
