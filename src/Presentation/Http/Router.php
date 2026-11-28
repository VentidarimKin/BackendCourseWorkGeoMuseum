<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Presentation\View;

/** Единая точка входа: сопоставляет адрес запроса с обработчиком. */
final class Router
{
    /** @var array<string, array<string, callable>> */
    private array $routes = [];

    public function __construct(private readonly View $view)
    {
    }

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        $handler = $this->routes[$method][$path] ?? null;
        if ($handler === null) {
            http_response_code(404);
            echo $this->view->render('errors/404', [], 'Страница не найдена');
            return;
        }

        echo $handler();
    }
}
