<?php

declare(strict_types=1);

namespace Museum\Presentation\Http;

use Museum\Application\ListTicketTypes;
use Museum\Presentation\View;

/** Страница «Билеты». */
final class TicketController
{
    public function __construct(
        private readonly ListTicketTypes $listTicketTypes,
        private readonly View $view,
    ) {
    }

    /** @param array<string, string> $params */
    public function index(array $params = []): string
    {
        return $this->view->render('tickets', ['tickets' => $this->listTicketTypes->execute()], 'Билеты');
    }
}
