<?php

declare(strict_types=1);

namespace Museum\Presentation;

/** Вывод страниц: шаблон страницы вставляется в общий шаблон layout. */
final class View
{
    /**
     * @param array<string, mixed> $shared значения, доступные во всех шаблонах (например, сведения о музее)
     */
    public function __construct(
        private readonly string $templatesDir,
        private readonly array $shared = [],
    ) {
    }

    /**
     * @param array<string, mixed> $data
     * @param string|null $title название страницы; к нему добавляется название музея
     */
    public function render(string $template, array $data = [], ?string $title = null): string
    {
        $siteName = (string) ($this->shared['museum']['short_name'] ?? 'Музей');
        $fullTitle = $title === null ? $siteName : $title . ' — ' . $siteName;

        $content = $this->capture($template, $data);
        return $this->capture('layout', ['content' => $content, 'title' => $fullTitle]);
    }

    /** @param array<string, mixed> $data */
    private function capture(string $template, array $data): string
    {
        extract($data + $this->shared, EXTR_SKIP);
        ob_start();
        require $this->templatesDir . '/' . $template . '.php';
        return (string) ob_get_clean();
    }
}
