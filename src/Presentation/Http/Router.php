<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Presentation\View;

/**
 * Единая точка входа: сопоставляет адрес запроса с обработчиком.
 * В адресе можно указывать параметры: {name} (любой текст до «/») или {name:regex},
 * например /exhibits/{id:\d+}. Значения параметров передаются обработчику массивом.
 */
final class Router
{
    /** @var list<array{method: string, regex: string, handler: callable}> */
    private array $routes = [];

    public function __construct(private readonly View $view)
    {
    }

    public function get(string $pattern, callable $handler): void
    {
        $this->add('GET', $pattern, $handler);
    }

    /** Маршрут для отправки форм (данные приходят методом POST). */
    public function post(string $pattern, callable $handler): void
    {
        $this->add('POST', $pattern, $handler);
    }

    private function add(string $method, string $pattern, callable $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'regex' => $this->compile($pattern),
            'handler' => $handler,
        ];
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        if ($path !== '/') {
            $path = rtrim($path, '/');
        }

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            if (preg_match($route['regex'], $path, $matches) === 1) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                echo ($route['handler'])($params);
                return;
            }
        }

        http_response_code(404);
        echo $this->view->render('errors/404', [], 'Страница не найдена');
    }

    private function compile(string $pattern): string
    {
        $regex = preg_replace_callback(
            '/\{(\w+)(?::([^}]+))?\}/',
            static fn (array $m): string => '(?P<' . $m[1] . '>' . ($m[2] ?? '[^/]+') . ')',
            $pattern
        );

        return '#^' . $regex . '$#';
    }
}
