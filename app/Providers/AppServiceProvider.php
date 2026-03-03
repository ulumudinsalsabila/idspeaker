<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use App\Services\StatusService;
use App\Message;
use App\Models\Event;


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

        View::composer('Dashboard.main', function ($view) {
            $dashboardMessagesCount = 0;
            $dashboardPendingReservations = 0;
            try {
                $dashboardMessagesCount = Message::count();
                $requestedId = config('system.status.requested');
                if ($requestedId !== null) {
                    $dashboardPendingReservations = Event::where('status_id', $requestedId)->count();
                }
            } catch (\Throwable $e) {
            }
            $view->with(compact('dashboardMessagesCount', 'dashboardPendingReservations'));
        });
    }
}
