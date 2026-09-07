<?php
namespace Golem\Http\Controllers;

use Golem\Model\User;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

abstract class Controller extends BaseController 
{
    use AuthorizesRequests, ValidatesRequests;

    protected $app;

    protected $path="golem::";

    public function boot( $app ) {
        
        $data = [];       

        if( method_exists($app, "share") ) 
        {
            if(is_array($app->share()) ) {
                $data = array_merge($data, $app->share());
            }
        }

        if( method_exists($this, "share") ) {
           $this->share( $data, $app );
        }

        if( method_exists($app, "boot") ) {
            $app->boot();
        }       
        // $style     = ($app->style = app("style"));

        // $data["skin"]   = ($app->skin = app("skin"));
        // $data['style']  = (function($key){
        //     return app("style")->get($key);
        // });
        
        view()->share($data);
        
        $this->app = $app;
    }

    public function render($view=null, $data=[], $mergeData=[])
    {
        if( view()->exists( ($view = $this->path.$view) ) )
		{
			return view($view, $data, $mergeData);
		}

		return "ERROR 404 :: La vista {$view} no existe.";
    }
}