<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Application\ListNews;
use Museum\Presentation\View;

/** Страница «Новости и события» с постраничным выводом. */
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
        $rawPage = $_GET['page'] ?? '1';
        $page = is_string($rawPage) && ctype_digit($rawPage) ? (int) $rawPage : 1;
        $result = $this->listNews->execute($page, ListNews::DEFAULT_PER_PAGE);

        return $this->view->render('news', [
            'news' => $result['items'],
            'page' => $result['page'],
            'totalPages' => $result['totalPages'],
        ], 'Новости и события');
    }
}
