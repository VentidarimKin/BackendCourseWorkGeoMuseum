<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Application\ListNews;
use Museum\Presentation\View;

/** Страница «Новости и события». */
final class NewsController
{
    public function __construct(
        private readonly ListNews $listNews,
        private readonly View $view,
    ) {
    }

    /** @param array<string, string> $params */
    public function index(array $params = []): string
    {
        return $this->view->render('news', ['news' => $this->listNews->execute()], 'Новости и события');
    }
}
