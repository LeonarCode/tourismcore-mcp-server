<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/database.php';
require __DIR__ . '/../app/controllers/ContentController.php';

session_start();
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));

$controller = new ContentController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->save();
} else {
    $controller->index();
}