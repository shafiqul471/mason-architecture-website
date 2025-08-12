<?php

namespace App\Providers;

use App\Models\Category;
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
        view()->composer('*', function ($view) {
            $view->with('siteSetting', \App\Models\SiteSetting::first());
        });


        view()->composer('frontend.components.nav', function ($view) {
            $view->with('categories', Category::all());
        });
    }
}
