<?php

/** @var \App\Core\App $router */

$router->get('/', 'HomeController@index');

$router->get('/login', 'AuthController@login');

$router->get('/registro', 'AuthController@registro');