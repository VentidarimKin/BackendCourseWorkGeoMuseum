<?php

declare(strict_types=1);

namespace Museum\Domain;

use DateTimeImmutable;

/**
 * Новость или событие. Для новости дата означает день публикации,
 * для события (kind = 'event') день, когда оно состоится.
 */
final class NewsItem
{
    public const KIND_NEWS = 'news';
    public const KIND_EVENT = 'event';

    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $body,
        public readonly string $kind,
        public readonly DateTimeImmutable $date,
    ) {
    }

    public function isEvent(): bool
    {
        return $this->kind === self::KIND_EVENT;
    }
}
