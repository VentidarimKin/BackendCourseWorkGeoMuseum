<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Application\ListExhibits;
use Museum\Presentation\View;

/** Главная страница. */
final class HomeController
{
    public function __construct(
        private readonly ListExhibits $listExhibits,
        private readonly View $view,
    ) {
    }

    /** @param array<string, string> $params */
    public function index(array $params = []): string
    {
        return $this->view->render('home', [
            'exhibits' => $this->listExhibits->execute(),
        ]);
    }
}
