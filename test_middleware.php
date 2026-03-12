<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$router = $app->make('router');
$request = Illuminate\Http\Request::create('/api/user-dashboard', 'GET');
$route = $router->getRoutes()->match($request);
print_r($router->gatherRouteMiddleware($route));
