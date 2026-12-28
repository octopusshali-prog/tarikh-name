<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator; 
use App\Models\HeaderSetting;
use App\Models\FooterSetting;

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
        View::composer('app.*', function ($view) {
            $view->with('header', HeaderSetting::with('links')->active()->first());
            $view->with('footer', FooterSetting::with('links')->active()->first());
        });
            Paginator::useBootstrapFive(); 
    }
}
