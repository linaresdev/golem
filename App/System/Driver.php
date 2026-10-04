<?php
namespace Golem;

class Driver {

    public function info() {

        return [
            'name' => 'Golem',
            'authors' => [                
                "name" => "Ramon A Linares Febles",
                "email" => "rlinareslf@gmail.com"                
            ],
            'license' => 'Mit',
            'support' => 'https://github.com/linaresdev/golem',
            'version' => 'V-0.0',
            'description' => 'Aplicativo de soporte para paquetes y contenidos'
        ];
    }

    public function app() {

        return [
            'type'      => 'packages',
            'slug'      => 'golem',
            'driver'    => \Golem\Driver::class,
            'token'     => NULL,
            'state'     => true
        ];
    }

    public function configs() {
        return [
            "app.locale"        => "es",
            "app.faker_locale"  => "es_DO",
            "app.charset"       => "utf-8",
            "app.skin"          => "night",
            "app.timezone"      => "America/Santo_Domingo"
        ];
    }

    public function drivers() 
    {
        return [
        ];
    }

    public function providers() { 
        return [
            \Golem\Providers\GolemServiceProvider::class,
            \Golem\Providers\RouteServiceProvider::class
        ]; 
    }
    public function alias() { return []; }

    public function install($app) { }
    public function destroy($app) { }
}