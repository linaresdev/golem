<?php
namespace Golem\Core\Support;

use Golem\Core\Support\Temp;
use Golem\Core\Support\DriverValidate;

class Driver 
{
    public $libraries  = [];
    
    public $packages  = [];

    public $plugins   = [];

    public $themes    = [];

    public $widgets   = [];    

    public function __construct($lista)
    {
        foreach( $lista as $row ) {
            $this->add($row->file);
        }
	}

    public function applications() {
        return ((array) $this);
    }

    public function add($driver=null)
    {
        if( !empty(($app = $this->extract($driver)) ) ) 
        {
            if( array_key_exists($app["type"], ($store = ((array) $this))) )
            {
                if( !array_key_exists($app["slug"], $this->{$app["type"]}) ) {
                    $this->{$app["type"]}[$app["slug"]] = new $app["driver"];
                }
            }            
        }
    }

    public function extract($driver) 
    {
        if( is_string($driver) ) 
        {
            if( class_exists($driver) ) {
                $driver = new $driver;
            }
        }
       
        if( is_object($driver) ) {
            if( $this->validate($driver->app()) ) {
                return $driver->app();
            }
        }
    }

    public function validate($app)
    {
        $fillable = [
            "type" , "slug", "driver", "activated"
        ];
        
        foreach( $fillable as $field )
        {
            if( !array_key_exists($field, $app) ) {
                return false;
            }
        }

        if( is_string( $app["driver"] ) && !class_exists($app["driver"]) ) {
            return false;
        }

        return true;
    }    
}