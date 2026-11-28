<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Application\ListExhibits;
use Museum\Presentation\View;

/** Главная страница. */
final class HomeController
{
    private const TYPE_LABELS = [
        'mineral' => 'Минерал',
        'rock' => 'Горная порода',
        'fossil' => 'Окаменелость',
        'meteorite' => 'Метеорит',
    ];

    public function __construct(
        private readonly ListExhibits $listExhibits,
        private readonly View $view,
    ) {
    }

    public function index(): string
    {
        return $this->view->render('home', [
            'exhibits' => $this->listExhibits->execute(),
            'typeLabels' => self::TYPE_LABELS,
        ]);
    }
}
