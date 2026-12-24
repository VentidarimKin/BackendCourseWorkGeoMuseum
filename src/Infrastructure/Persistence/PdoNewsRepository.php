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

        return $this->mapRows($rows);
    }

    public function findPage(int $limit, int $offset): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, title, body, kind, published_at FROM news ORDER BY published_at DESC, id DESC LIMIT :limit OFFSET :offset'
        );
        $stmt->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $stmt->bindValue(':offset', max(0, $offset), PDO::PARAM_INT);
        $stmt->execute();

        return $this->mapRows($stmt->fetchAll());
    }

    public function countAll(): int
    {
        return (int) $this->pdo->query('SELECT COUNT(*) FROM news')->fetchColumn();
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @return list<NewsItem>
     */
    private function mapRows(array $rows): array
    {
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
