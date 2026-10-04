<?php
namespace Golem\Core\Providers;

use Golem\Core\Facade\Core;
use Golem\Core\Facade\Driver;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider {

    public function fillable() {
        return [
            "libraries",
            "packages",
            "plugins",
            "themes",
            "widgeds"
        ];
    }

    public function boot(){ }
    
    public function register() 
    {
        define("__GOLEM__", realpath(__DIR__ . "/../../../"));
        define("__HTTP__", __GOLEM__."/Http");
        define("__SYSTEM__", __GOLEM__."/System");
        
        require_once __DIR__ . "/../Common.php";    
        
    }

    public function bootThemes($themes) 
    {
        foreach( $themes as $theme )
        {
            $app = (object) $theme->app();
            
            if( $app->slug == config("app.skin") ) 
            {
                if( $this->app["files"]->exists( ($file = $app->driver) ) ) {
                    require_once( $file );
                }
            }

        }
    }

    public function bootComponents( $components )
    {
        foreach( $components as $app ) 
        {
            $driver = (object) $app->app();
            
            if( $this->app["files"]->exists(($driver = $driver->driver))) {
                include_once($driver);
            }
        }
    }
    
    public function makeContainers() 
    {
        foreach( $this->fillable() as $type ) {
            $this->{$type} = [];
        }
    }

    public function registerDrivers($drivers) 
    {
        foreach( $drivers as $row ) {
            if( in_array($row->type, $this->fillable()) ) {
                $this->{$row->type}[] = new $row->file;
            }
        }
    }

    public function rulsDriver() {
        return [
            "name"      => null,
            "slug"      => null,
            "authors"   => [],
            "driver"    => "driver",
            "token"     => null,
            "state"     => false,
        ];
    }

    public function mount($driver) 
    {       

        if( is_string($driver) ) {
            if( class_exists($driver) ) {
                $driver = new $driver;
            }
        }

        if( is_object($driver) ) {
            $data = [];
            $lista = array_merge($driver->info(), $driver->app());
            
            if( isset($this->{$lista["type"]}) && $lista["state"] )
            {
                foreach( $this->rulsDriver() as $key => $format )
                {
                    if( array_key_exists($key, $lista) ) {
                        if( $format == null ) {
                            $data[$key] = $lista[$key];
                        }
                        if( is_array($format) ) {
                            $data[$key] = $lista[$key];
                        }
                        if( $format == "driver" ) {
                            $data[$key] = $driver;
                        }
                        if( is_bool($format) ) {
                            $data[$key] = $lista[$key];
                        }
                    }
                }
                if( (count($data)) == 6 ) {
                    $this->{$lista["type"]}[] = $data;
                }
            }
        }
    }
}