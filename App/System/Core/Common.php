<?php

use Golem\Core\Facade\Core;

$this->app->bind("Core", function($app) {
    return new \Golem\Core\Support\Core(
        new \Golem\Core\Support\Loader($app)
    );
});

$app = $this->app;

## BIBLIOTECAS BÁSICAS
Core::load( "url", new \Golem\Core\Support\Url($app) );
Core::load( "finder", new \Golem\Core\Support\Finder($app) );
Core::load( "temp", new \Golem\Core\Support\Temp($app) );
Core::load( "kernel", new \Golem\Core\Support\Kernel($app) );
//Core::load( "driver", new \Golem\Core\Support\Driver($app) );
Core::load( "guard", new \Golem\Core\Support\Guard($app) );

$this->app["core"]  = Core::load();

## COMMON HELPER
require_once(__DIR__."/Support/Helper.php");

## URLS
Core::url([
    "{base}" => Core::dir()
]);

## PATHS
$migrations = str_replace(
    base_path('/'), '/', __SYSTEM__."/Install/Database/Migrations"
);

Core::path([
    "{system}"      => __SYSTEM__,
    "{http}"        => __HTTP__,
    "{base}"        => realpath(__DIR__."/../../"),
    "{migrations}"  => $migrations,
    "{tmp}"         => env("APP_TMP", base_path("tmps")),
    "{public}"      => public_path(Core::dir()),
    "{cdn}"         => "{public}/cdn"
]);

## Start Core Applications
//$dr = new \Golem\Driver();
//Core::run(\Golem\Driver::class);

if( env("APP_GOLEM_STATE", false) ) 
{
    $this->makeContainers();

    $this->mount(\Golem\Driver::class);
    
    //$drivers = new \Golem\Core\Support\Driver(Core::driverlinks());
    //$this->app["drivers"] = $drivers;
    
    ## LOAD LIBRARIES
    // foreach( $drivers->libraries as $library ) {
    //     Core::run($library);
    // }

    // ## LOAD PACKAGES
    foreach( $this->packages as $package ) {
        Core::run($package["driver"]);
    }
}else {
    
    //Core::run(\Golem\Install\Driver::class);
}
