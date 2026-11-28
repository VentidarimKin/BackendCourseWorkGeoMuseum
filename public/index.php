<?php

declare(strict_types=1);

// Единая точка входа: все запросы, для которых нет файла в public/, приходят сюда
$router = require dirname(__DIR__) . '/src/bootstrap.php';
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
