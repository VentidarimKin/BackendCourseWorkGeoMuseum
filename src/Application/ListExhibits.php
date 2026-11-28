<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\Exhibit;
use Museum\Domain\ExhibitRepository;

/** Сценарий: получить список экспонатов для показа посетителю. */
final class ListExhibits
{
    public function __construct(private readonly ExhibitRepository $exhibits)
    {
    }

    /** @return list<Exhibit> */
    public function execute(): array
    {
        return $this->exhibits->findAll();
    }
}
