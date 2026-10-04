<?php
namespace Golem\Admin;

class Driver 
{
    public function info() {
        return [
            'name' => 'Admin',
            'authors' => [
                "name" => "Ramon A Linares Febles",
                "email" => "rlinareslf@gmail.com"
            ],
            'license' => 'Mit',
            'support' => 'https://support.lc',
            'version' => 'V-0.0',
            'description' => 'Galia Manager'
        ];
    }

    public function app() 
    {
        return [
            'type'      => 'packages',
            'slug'      => 'admin',
            'driver'    => \Gole\Admin\Driver::class,
            'token'     => NULL,
            'state'     => true
        ];
    }

    public function providers() { return []; }
    public function alias() { return []; }

    public function install($app) { }
    public function destroy($app) { }

}