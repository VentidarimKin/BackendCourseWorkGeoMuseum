<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Database;

use PDO;

/** Создание подключения к PostgreSQL по настройкам из переменных окружения. */
final class Connection
{
    public static function create(): PDO
    {
        $dsn = sprintf(
            'pgsql:host=%s;port=%s;dbname=%s',
            self::env('DB_HOST', 'db'),
            self::env('DB_PORT', '5432'),
            self::env('DB_NAME', 'geomuseum'),
        );

        return new PDO($dsn, self::env('DB_USER', 'geomuseum'), self::env('DB_PASSWORD', ''), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }

    private static function env(string $name, string $default): string
    {
        $value = getenv($name);
        return $value === false ? $default : $value;
    }
}
