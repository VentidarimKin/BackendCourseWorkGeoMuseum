<?php

declare(strict_types=1);

use Museum\Application\AuthenticateAdmin;
use Museum\Application\DeleteExhibit;
use Museum\Application\DeleteExhibitPhoto;
use Museum\Application\GetExhibit;
use Museum\Application\ListExhibits;
use Museum\Application\ListFeaturedExhibits;
use Museum\Application\ListNews;
use Museum\Application\ListTicketTypes;
use Museum\Application\ListUpcomingEvents;
use Museum\Application\SaveExhibit;
use Museum\Infrastructure\Database\Connection;
use Museum\Infrastructure\Persistence\PdoAdminRepository;
use Museum\Infrastructure\Persistence\PdoExhibitRepository;
use Museum\Infrastructure\Persistence\PdoNewsRepository;
use Museum\Infrastructure\Persistence\PdoTicketTypeRepository;
use Museum\Infrastructure\Storage\LocalFileStorage;
use Museum\Presentation\AdminSession;
use Museum\Presentation\Http\AdminController;
use Museum\Presentation\Http\ExhibitController;
use Museum\Presentation\Http\HomeController;
use Museum\Presentation\Http\InfoController;
use Museum\Presentation\Http\NewsController;
use Museum\Presentation\Http\TicketController;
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
$ticketTypes = new PdoTicketTypeRepository($pdo);
$newsItems = new PdoNewsRepository($pdo);
$admins = new PdoAdminRepository($pdo);
$files = new LocalFileStorage(dirname(__DIR__) . '/public');

// Сценарии использования
$listExhibits = new ListExhibits($exhibits);
$getExhibit = new GetExhibit($exhibits);
$listTicketTypes = new ListTicketTypes($ticketTypes);
$listNews = new ListNews($newsItems);
$listFeatured = new ListFeaturedExhibits($exhibits);
$listUpcomingEvents = new ListUpcomingEvents($newsItems);
$authenticateAdmin = new AuthenticateAdmin($admins);
$saveExhibit = new SaveExhibit($exhibits, $files);
$deleteExhibit = new DeleteExhibit($exhibits, $files);
$deleteExhibitPhoto = new DeleteExhibitPhoto($exhibits, $files);

// Слой представления
$museum = require dirname(__DIR__) . '/config/museum.php';
$view = new View(dirname(__DIR__) . '/templates', ['museum' => $museum]);
$home = new HomeController($listFeatured, $listUpcomingEvents, $view);
$exhibitPages = new ExhibitController($listExhibits, $getExhibit, $view);
$info = new InfoController($view);
$tickets = new TicketController($listTicketTypes, $view);
$news = new NewsController($listNews, $view);
$adminPages = new AdminController(
    $authenticateAdmin, $listExhibits, $getExhibit, $saveExhibit, $deleteExhibit, $deleteExhibitPhoto, new AdminSession(), $view
);

$router = new Router($view);
$router->get('/', [$home, 'index']);
$router->get('/exhibits', [$exhibitPages, 'index']);
$router->get('/exhibits/{id:\d+}', [$exhibitPages, 'show']);
$router->get('/tickets', [$tickets, 'index']);
$router->get('/news', [$news, 'index']);
$router->get('/about', [$info, 'about']);
$router->get('/visit', [$info, 'visit']);

// Раздел администратора
$router->get('/admin/login', [$adminPages, 'loginForm']);
$router->post('/admin/login', [$adminPages, 'login']);
$router->post('/admin/logout', [$adminPages, 'logout']);
$router->get('/admin', [$adminPages, 'index']);
$router->get('/admin/exhibits', [$adminPages, 'index']);
$router->get('/admin/exhibits/new', [$adminPages, 'form']);
$router->get('/admin/exhibits/{id:\d+}/edit', [$adminPages, 'form']);
$router->post('/admin/exhibits', [$adminPages, 'save']);
$router->post('/admin/exhibits/{id:\d+}', [$adminPages, 'save']);
$router->post('/admin/exhibits/{id:\d+}/delete', [$adminPages, 'delete']);
$router->post('/admin/exhibits/{id:\d+}/photos/{photo_id:\d+}/delete', [$adminPages, 'deletePhoto']);

return $router;
