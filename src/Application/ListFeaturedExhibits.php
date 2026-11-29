<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\Exhibit;
use Museum\Domain\ExhibitRepository;

/** Сценарий: подборка экспонатов для главной страницы. */
final class ListFeaturedExhibits
{
    public function __construct(private readonly ExhibitRepository $exhibits)
    {
    }

    /**
     * Экспонаты с признаком «избранный»; если таких нет, первые по списку.
     *
     * @return list<Exhibit>
     */
    public function execute(int $limit = 3): array
    {
        $all = $this->exhibits->findAll();
        $featured = array_values(array_filter($all, static fn (Exhibit $e): bool => $e->isFeatured));

        return array_slice($featured !== [] ? $featured : $all, 0, $limit);
    }
}
