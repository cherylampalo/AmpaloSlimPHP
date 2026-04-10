<?php
require __DIR__ . '/../vendor/autoload.php';

use Slim\Factory\AppFactory;

session_start(); // enable sessions

$app = AppFactory::create();
$app->addBodyParsingMiddleware();

// Include routes
require __DIR__ . '/../src/routes.php';

$app->run();
