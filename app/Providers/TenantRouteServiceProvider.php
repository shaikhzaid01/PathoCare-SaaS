<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class TenantRouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if (file_exists(base_path('routes/tenant.php'))) {
            Route::middleware('web')
                ->group(base_path('routes/tenant.php'));
        }
    }
}
