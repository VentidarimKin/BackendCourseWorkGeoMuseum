<?php

declare(strict_types=1);

/** Экранирование текста при выводе в HTML. Используется во всех шаблонах. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
