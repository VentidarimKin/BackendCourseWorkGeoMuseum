<?php

declare(strict_types=1);

use Museum\Application\GetExhibit;
use Museum\Application\ListExhibits;
use Museum\Infrastructure\Database\Connection;
use Museum\Infrastructure\Persistence\PdoExhibitRepository;
use Museum\Presentation\Http\ExhibitController;
use Museum\Presentation\Http\HomeController;
use Museum\Presentation\Http\InfoController;
use Museum\Presentation\Http\Router;
use Museum\Presentation\View;

/**
 * Начало работы приложения: автозагрузка классов и сборка объектов.
 * Здесь, и только здесь, слои связываются друг с другом (внедрение зависимостей
 * через конструкторы вручную). Возвращает маршрутизатор.
 */

spl_autoload_register(static function (string $class): void {
    $prefix = 'Museum\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }
    $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require __DIR__ . '/Presentation/helpers.php';

// Внешний слой: подключение к базе и реализация хранилища
$pdo = Connection::create();
$exhibits = new PdoExhibitRepository($pdo);

// Сценарии использования
$listExhibits = new ListExhibits($exhibits);
$getExhibit = new GetExhibit($exhibits);

// Слой представления
$museum = require dirname(__DIR__) . '/config/museum.php';
$view = new View(dirname(__DIR__) . '/templates', ['museum' => $museum]);
$home = new HomeController($listExhibits, $view);
$exhibitPages = new ExhibitController($listExhibits, $getExhibit, $view);
$info = new InfoController($view);

$router = new Router($view);
$router->get('/', [$home, 'index']);
$router->get('/exhibits', [$exhibitPages, 'index']);
$router->get('/exhibits/{id:\d+}', [$exhibitPages, 'show']);
$router->get('/about', [$info, 'about']);
$router->get('/visit', [$info, 'visit']);

return $router;
