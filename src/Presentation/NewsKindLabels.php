<?php

declare(strict_types=1);

namespace Museum\Presentation;

/** Русские названия видов записей ленты для показа посетителю. */
final class NewsKindLabels
{
    private const LABELS = [
        'news' => 'Новость',
        'event' => 'Событие',
    ];

    public static function of(string $kind): string
    {
        return self::LABELS[$kind] ?? $kind;
    }
}
