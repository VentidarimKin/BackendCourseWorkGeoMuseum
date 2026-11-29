<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use DateTimeImmutable;
use Museum\Application\ListFeaturedExhibits;
use Museum\Application\ListUpcomingEvents;
use Museum\Presentation\View;

/** Главная страница. */
final class HomeController
{
    public function __construct(
        private readonly ListFeaturedExhibits $listFeatured,
        private readonly ListUpcomingEvents $listUpcomingEvents,
        private readonly View $view,
    ) {
    }

    /** @param array<string, string> $params */
    public function index(array $params = []): string
    {
        return $this->view->render('home', [
            'featured' => $this->listFeatured->execute(3),
            'events' => $this->listUpcomingEvents->execute(new DateTimeImmutable('today'), 3),
        ]);
    }
}
