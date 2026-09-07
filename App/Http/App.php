<?php

$this->loadMigrationsFrom( __path("{system}/Database/Migrations") );

$this->loadViewsFrom(__DIR__.'/Views', 'golem');