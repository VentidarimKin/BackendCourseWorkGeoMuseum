<?php

declare(strict_types=1);

/** Экранирование текста при выводе в HTML. Используется во всех шаблонах. */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Краткая выдержка из текста: не длиннее $length символов, обрезается по пробелу. */
function excerpt(string $text, int $length = 140): string
{
    if (preg_match('/^.{0,' . $length . '}/us', $text, $m) !== 1 || $m[0] === $text) {
        return $text;
    }

    $cut = $m[0];
    $space = strrpos($cut, ' ');
    if ($space !== false && $space > strlen($cut) / 2) {
        $cut = substr($cut, 0, $space);
    }

    return rtrim($cut, " \t\n\r,.;:-") . '…';
}
