<?php
namespace Golem\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;

class RouteServiceProvider extends ServiceProvider {

    protected $namespace = "Golem\\Http\\Controllers";

    public function boot() {
        parent::boot();
    }

    public function map() {
        Route::middleware("web")
            ->namespace($this->namespace)
            ->group(__path('{http}/Routes/app.php'));
    }

}