<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Persistence;

use Museum\Domain\Exhibit;
use Museum\Domain\ExhibitRepository;
use PDO;

/** Хранилище экспонатов в PostgreSQL (через PDO). */
final class PdoExhibitRepository implements ExhibitRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAll(): array
    {
        // Значения от пользователя в запрос не попадают, поэтому prepare не нужен;
        // там, где они появятся (поиск, карточка по id), используем подготовленные запросы.
        $rows = $this->pdo->query(
            'SELECT id, title, type, description, age_period, find_place, hall,
                    photo_path, model_path, model_format, is_featured
             FROM exhibits
             ORDER BY is_featured DESC, title'
        )->fetchAll();

        return array_map(
            static fn (array $r): Exhibit => new Exhibit(
                (int) $r['id'],
                $r['title'],
                $r['type'],
                $r['description'],
                $r['age_period'],
                $r['find_place'],
                $r['hall'],
                $r['photo_path'],
                $r['model_path'],
                $r['model_format'],
                in_array($r['is_featured'], [true, 't', 'true', 1, '1'], true),
            ),
            $rows
        );
    }
}
