<?php

declare(strict_types=1);

namespace Museum\Presentation;

/** Русские названия типов экспонатов для показа посетителю. */
final class ExhibitTypeLabels
{
    private const LABELS = [
        'mineral' => 'Минерал',
        'rock' => 'Горная порода',
        'fossil' => 'Окаменелость',
        'meteorite' => 'Метеорит',
    ];

    public static function of(string $type): string
    {
        return self::LABELS[$type] ?? $type;
    }
}
