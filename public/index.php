<?php

declare(strict_types=1);

use Sterisma\Flashlite\Application\Flashlite;
use Sterisma\Flashlite\Middlewares\CorsMiddleware;

require __DIR__ . "../../vendor/autoload.php";

$app = new Flashlite(dirname(__DIR__));

$app->config('app.debug', (bool) $_ENV['APP_DEBUG']);
$app->config('log.enable', (bool) $_ENV['LOG_ENABLE']);
$app->config('logger.path', dirname(__DIR__) . "/app/storage/logs/app.log");
$app->config('view.path', dirname(__DIR__) . "/app/Views");

$app->middleware(CorsMiddleware::class);

$app->loadRoutesFromDirectory(dirname(__DIR__) . "/app/Routes");

$app->run();
