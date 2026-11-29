<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\NewsItem;
use Museum\Domain\NewsRepository;

/** Сценарий: получить ленту новостей и событий. */
final class ListNews
{
    public function __construct(private readonly NewsRepository $news)
    {
    }

    /** @return list<NewsItem> */
    public function execute(): array
    {
        return $this->news->findAll();
    }
}
