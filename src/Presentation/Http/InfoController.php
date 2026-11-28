<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Presentation\View;

/** Информационные страницы: «О музее» и «Посетителям». Данные берутся из config/museum.php. */
final class InfoController
{
    public function __construct(private readonly View $view)
    {
    }

    /** @param array<string, string> $params */
    public function about(array $params = []): string
    {
        return $this->view->render('about', [], 'О музее');
    }

    /** @param array<string, string> $params */
    public function visit(array $params = []): string
    {
        return $this->view->render('visit', [], 'Посетителям');
    }
}
