#!/usr/bin/env php
<?php

use App\Cli\ShoppingCommand;
use Symfony\Component\Console\Application;

if (file_exists(__DIR__ . '/../../autoload.php')) {
    require __DIR__ . '/../../autoload.php';
} else {
    require __DIR__ . '/vendor/autoload.php';
}

$app = new Application('Widget Store', '1.0.0');

$app->addCommand(new ShoppingCommand());

$app->run();
