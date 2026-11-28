<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Persistence;

use Museum\Domain\Exhibit;
use Museum\Domain\ExhibitRepository;
use PDO;

/** Хранилище экспонатов в PostgreSQL (через PDO). */
final class PdoExhibitRepository implements ExhibitRepository
{
    private const COLUMNS = 'id, title, type, description, age_period, find_place, hall,
                             photo_path, model_path, model_format, is_featured';

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAll(): array
    {
        // Значения от пользователя в запрос не попадают, поэтому здесь prepare не нужен
        $rows = $this->pdo->query(
            'SELECT ' . self::COLUMNS . ' FROM exhibits ORDER BY is_featured DESC, title'
        )->fetchAll();

        return array_map(fn (array $row): Exhibit => $this->toExhibit($row), $rows);
    }

    public function findById(int $id): ?Exhibit
    {
        // Номер приходит из адреса страницы, поэтому передаём его подготовленным запросом
        $stmt = $this->pdo->prepare('SELECT ' . self::COLUMNS . ' FROM exhibits WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();

        return $row === false ? null : $this->toExhibit($row);
    }

    /** @param array<string, mixed> $row */
    private function toExhibit(array $row): Exhibit
    {
        return new Exhibit(
            (int) $row['id'],
            $row['title'],
            $row['type'],
            $row['description'],
            $row['age_period'],
            $row['find_place'],
            $row['hall'],
            $row['photo_path'],
            $row['model_path'],
            $row['model_format'],
            in_array($row['is_featured'], [true, 't', 'true', 1, '1'], true),
        );
    }
}
