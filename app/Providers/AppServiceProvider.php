<?php

namespace App\Providers;

use App\Support\IntegrationLog;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Singleton: satu log integrasi per request
        $this->app->singleton(IntegrationLog::class);
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
    }
}
