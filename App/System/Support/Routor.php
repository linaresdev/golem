<?php
namespace Golem\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

class Routor {

    protected $routes = [
    ];

    public function __construct() {
        $rdb = app('db')->table("routors");
        $slug = request()->path();

        if( ($route = $rdb->where("slug", $slug)->first()) ?? false ) {
            Route::get($route->slug, $route->controller);
        }
    }

    public function add() {
    }
}