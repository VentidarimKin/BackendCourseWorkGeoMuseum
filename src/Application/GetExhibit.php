<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\Exhibit;
use Museum\Domain\ExhibitRepository;

/** Сценарий: получить один экспонат для страницы с описанием. */
final class GetExhibit
{
    public function __construct(private readonly ExhibitRepository $exhibits)
    {
    }

    /** Возвращает null, если экспоната с таким номером нет. */
    public function execute(int $id): ?Exhibit
    {
        return $this->exhibits->findById($id);
    }
}
