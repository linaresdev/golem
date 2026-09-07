<?php

$routor = new \Golem\Support\Routor(app("db"));

Route::fallback(function () {
    return "ERROR 404";
});