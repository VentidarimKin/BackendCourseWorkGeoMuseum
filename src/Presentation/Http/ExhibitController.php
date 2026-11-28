<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Application\GetExhibit;
use Museum\Application\ListExhibits;
use Museum\Presentation\View;

/** Страницы экспонатов: список и карточка. */
final class ExhibitController
{
    /** Наибольший номер, который помещается в столбец integer. */
    private const MAX_ID = 2147483647;

    public function __construct(
        private readonly ListExhibits $listExhibits,
        private readonly GetExhibit $getExhibit,
        private readonly View $view,
    ) {
    }

    /** @param array<string, string> $params */
    public function index(array $params = []): string
    {
        return $this->view->render(
            'exhibits/index',
            ['exhibits' => $this->listExhibits->execute()],
            'Экспонаты — Геологический музей'
        );
    }

    /** @param array<string, string> $params */
    public function show(array $params = []): string
    {
        $id = (int) ($params['id'] ?? 0);
        $exhibit = ($id >= 1 && $id <= self::MAX_ID) ? $this->getExhibit->execute($id) : null;

        if ($exhibit === null) {
            http_response_code(404);
            return $this->view->render('errors/404', [], 'Страница не найдена — Геологический музей');
        }

        return $this->view->render(
            'exhibits/show',
            ['exhibit' => $exhibit],
            $exhibit->title . ' — Геологический музей'
        );
    }
}
