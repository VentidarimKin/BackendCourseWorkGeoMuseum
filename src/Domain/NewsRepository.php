<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Порт хранилища новостей и событий. */
interface NewsRepository
{
    /** @return list<NewsItem> сначала самые поздние по дате */
    public function findAll(): array;
}
