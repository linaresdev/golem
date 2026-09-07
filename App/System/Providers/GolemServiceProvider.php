<?php
namespace Golem\Providers;

use Illuminate\Support\ServiceProvider;

class GolemServiceProvider extends ServiceProvider {

    public function boot() {
        require_once(__path('{http}/App.php'));
    }

    public function register() {
        //dd(__path('{system}'));
    }
}