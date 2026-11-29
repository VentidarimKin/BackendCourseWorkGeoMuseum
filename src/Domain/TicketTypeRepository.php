<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Порт хранилища видов билетов. */
interface TicketTypeRepository
{
    /** @return list<TicketType> в порядке показа посетителю */
    public function findAll(): array;
}
