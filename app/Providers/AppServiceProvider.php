<?php

namespace App\Providers;

use App\Services\TourismApiService;
use App\View\Composers\NavigationComposer;
use Illuminate\Support\Facades\View;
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
        View::composer('layouts.app', NavigationComposer::class);

        View::composer('layouts.app', function ($view) {
            $api = app(TourismApiService::class);
            $view->with('apiConnected', $api->isConnected());
            $view->with('apiBaseUrl', $api->getBaseUrl());
        });
    }
}
