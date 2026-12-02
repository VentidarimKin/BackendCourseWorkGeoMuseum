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

/** Цена для показа посетителю: «300 ₽», «199,50 ₽» или «Бесплатно». */
function price(string $amount): string
{
    $value = (float) $amount;
    if ($value == 0.0) {
        return 'Бесплатно';
    }
    $decimals = fmod($value, 1.0) === 0.0 ? 0 : 2;

    return number_format($value, $decimals, ',', ' ') . "\u{00A0}₽";
}

/** Дата по-русски: «21 января 1890». */
function ru_date(DateTimeInterface $date): string
{
    static $months = [
        1 => 'января', 2 => 'февраля', 3 => 'марта', 4 => 'апреля', 5 => 'мая', 6 => 'июня',
        7 => 'июля', 8 => 'августа', 9 => 'сентября', 10 => 'октября', 11 => 'ноября', 12 => 'декабря',
    ];

    return $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');
}

/** Адрес файла на сайте: пути в базе заданы от корня сайта (public) без начального «/». */
function public_url(string $path): string
{
    return '/' . ltrim($path, '/');
}

/** Скрытое поле с маркером защиты формы от отправки с чужого сайта. */
function csrf_field(string $token): string
{
    return '<input type="hidden" name="csrf" value="' . e($token) . '">';
}
