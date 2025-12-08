<?php

namespace App\Providers;

use Roots\Acorn\Sage\SageServiceProvider;

class RouteServiceProvider extends SageServiceProvider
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
        $this->loadRoutesFrom(app_path('routes/web.php'));
    }
}
