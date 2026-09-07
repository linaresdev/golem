<?php
namespace Golem\Http\Controllers;

use Golem\Http\Support\DefaultSupport;

class DefaultController extends Controller {

    public function __construct( DefaultSupport $app ) {
        $this->boot($app);
    }

    public function nosotros() {
        return $this->render('nosotros', $this->app->nosotros());
    }
}