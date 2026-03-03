<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use App\Services\StatusService;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Suppress PHP 8.4+ deprecation notices from Laravel 8 / vendor (implicit nullable params)
        if (PHP_VERSION_ID >= 80400) {
            error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);
        }
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        $status = StatusService::getCodeByName();
        $statusDesc = StatusService::getDescByName();
        config([
            'system.status' => $status,
            'system.status_desc' => $statusDesc
        ]);
    }
}
