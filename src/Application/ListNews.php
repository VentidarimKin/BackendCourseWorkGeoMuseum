<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\NewsItem;
use Museum\Domain\NewsRepository;

/** Сценарий: получить страницу ленты новостей и событий. */
final class ListNews
{
    public const DEFAULT_PER_PAGE = 2;

    public function __construct(private readonly NewsRepository $news)
    {
    }

    /**
     * @return array{items: list<NewsItem>, page: int, totalPages: int, total: int}
     */
    public function execute(int $page = 1, int $perPage = self::DEFAULT_PER_PAGE): array
    {
        $perPage = max(1, $perPage);
        $total = $this->news->countAll();
        $totalPages = max(1, (int) ceil($total / $perPage));
        $currentPage = min(max(1, $page), $totalPages);
        $offset = ($currentPage - 1) * $perPage;

        return [
            'items' => $this->news->findPage($perPage, $offset),
            'page' => $currentPage,
            'totalPages' => $totalPages,
            'total' => $total,
        ];
    }
}
