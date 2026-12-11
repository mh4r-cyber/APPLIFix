<?php

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// The Laravel app lives in the "laravel" folder next to this file (htdocs/laravel).
$app_dir = __DIR__.'/laravel';

if (file_exists($maintenance = $app_dir.'/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $app_dir.'/vendor/autoload.php';

$app = require_once $app_dir.'/bootstrap/app.php';

// public/ files (build/, favicon, ...) sit in htdocs, not in laravel/public.
$app->usePublicPath(__DIR__);

$app->handleRequest(Request::capture());
