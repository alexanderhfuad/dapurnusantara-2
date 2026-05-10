<?php

// index.php - Entry point for Dapur Nusantara Laravel Application

// Set the Laravel application path
$appPath = __DIR__ . '/../laravel';

// Bootstrap the Laravel application
require_once $appPath . '/vendor/autoload.php';

$app = require_once $appPath . '/bootstrap/app.php';

// Handle the incoming request
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);