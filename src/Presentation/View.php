<?php

declare(strict_types=1);

namespace Museum\Presentation;

/** Вывод страниц: шаблон страницы вставляется в общий шаблон layout. */
final class View
{
    public function __construct(private readonly string $templatesDir)
    {
    }

    /** @param array<string, mixed> $data */
    public function render(string $template, array $data = [], string $title = 'Геологический музей'): string
    {
        $content = $this->capture($template, $data);
        return $this->capture('layout', ['content' => $content, 'title' => $title]);
    }

    /** @param array<string, mixed> $data */
    private function capture(string $template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require $this->templatesDir . '/' . $template . '.php';
        return (string) ob_get_clean();
    }
}
