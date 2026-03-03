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
        //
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
