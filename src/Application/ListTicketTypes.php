<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\TicketType;
use Museum\Domain\TicketTypeRepository;

/** Сценарий: получить виды билетов и цены для страницы «Билеты». */
final class ListTicketTypes
{
    public function __construct(private readonly TicketTypeRepository $tickets)
    {
    }

    /** @return list<TicketType> */
    public function execute(): array
    {
        return $this->tickets->findAll();
    }
}
