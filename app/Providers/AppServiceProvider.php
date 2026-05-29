<?php

namespace App\Providers;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Bagikan site_logo ke semua view (navbar, footer, admin, login)
        View::composer('*', function ($view) {
            try {
                $siteLogo = SiteSetting::get('site_logo');
            } catch (\Exception $e) {
                $siteLogo = null;
            }
            $view->with('siteLogo', $siteLogo);
        });
    }
}
