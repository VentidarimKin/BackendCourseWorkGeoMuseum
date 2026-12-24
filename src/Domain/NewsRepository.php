<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Порт хранилища новостей и событий. */
interface NewsRepository
{
    /** @return list<NewsItem> сначала самые поздние по дате */
    public function findAll(): array;

    /**
     * @return list<NewsItem> одна страница новостей, сначала самые поздние по дате
     */
    public function findPage(int $limit, int $offset): array;

    /** Общее число записей новостей и событий. */
    public function countAll(): int;
}
