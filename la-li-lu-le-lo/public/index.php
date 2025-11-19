<?php

require __DIR__ . '/vendor/autoload.php';

use Monolog\Logger;
use Monolog\Handler\StreamHandler;
use Symfony\Component\VarDumper\VarDumper;
use Carbon\Carbon;

// Monolog
$log = new Logger('main');
$log->pushHandler(new StreamHandler(__DIR__ . '/app.log', Logger::INFO));
$log->info("Проєкт запущено");

// VarDumper
VarDumper::dump(["status" => "OK", "message" => "VarDumper працює!"]);

// Carbon
$now = Carbon::now();
echo "Поточна дата: " . $now->toDateTimeString();

$router->add('/aboutme', function () {
    $controller = new \App\Controllers\AboutMeController();
    echo $controller->index();
});