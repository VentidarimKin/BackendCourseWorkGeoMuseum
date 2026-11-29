<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Persistence;

use DateTimeImmutable;
use Museum\Domain\NewsItem;
use Museum\Domain\NewsRepository;
use PDO;

/** Хранилище новостей и событий в PostgreSQL (через PDO). */
final class PdoNewsRepository implements NewsRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAll(): array
    {
        $rows = $this->pdo->query(
            'SELECT id, title, body, kind, published_at FROM news ORDER BY published_at DESC, id DESC'
        )->fetchAll();

        return array_map(
            static fn (array $row): NewsItem => new NewsItem(
                (int) $row['id'],
                $row['title'],
                $row['body'],
                $row['kind'],
                new DateTimeImmutable($row['published_at']),
            ),
            $rows
        );
    }
}
