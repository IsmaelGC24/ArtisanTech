<?php

namespace App\Providers;

use App\Util\MedellinWeather;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();
        View::composer('layouts.app', function ($view) {
            $view->with('weather', app(MedellinWeather::class)->getCurrent());
        });
    }
}
