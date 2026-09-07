<?php
namespace Moon\Support;

class Router {

    public $ruls = [
        "/" => [
            "title"     => "Portada",
            "view"      => "portada",
            "auth"      => false,
        ]
    ];

    public $groups = [
        "nosotros" => [
            "mision"    => [],
            "vision"    => [],
            "politicas" => []
        ],
        "servicios" => [
            "cotizaciones"      => [],
            "agendar-visita"    => [],
            "contrataciones"    => []
        ],
    ];

    public function add( $ruls, $args) 
    {
        
    }

    public function map() {
        return (array) $this;
    }

}