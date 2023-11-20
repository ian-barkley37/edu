<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Models\Setting;
use App\Models\Seo;
use App\Models\Theme;
class ViewServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Using a closure based composer...
        View::composer('*', function ($view) {
            $config = Setting::first(); // Get the first row from the settings table
            $view->with('config', $config);
        });
        View::composer('*', function ($view) {
            $seo = Seo::first(); // Get the first row from the settings table
            $view->with('seo', $seo);
        });
        View::composer('*', function ($view) {
            $getTheme = Theme::first(); // Get the first row from the settings table
            $view->with('theme', $getTheme);
            $theme_skin = json_decode($getTheme->theme_options, true);
            $view->with('theme_skin', $theme_skin);
        });


        View::composer('*', function ($view) {
            $getTheme = Theme::first(); // Get the first row from the settings table
            $view->with('menus', new \App\Models\Menu());
        });
    }
}
