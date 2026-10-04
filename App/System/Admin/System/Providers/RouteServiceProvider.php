<?php
namespace Golem\Admin\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider {

    public function boot() {
        parent::boot();
    }

    public function map() {
        Route::prefix(env('APP_ADMIN_PREFIX', 'admin'))->group(
            __path('{system}/Admin/Http/Route/app.php')
        );
    }

}