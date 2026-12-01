<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Persistence;

use Museum\Domain\Exhibit;
use Museum\Domain\ExhibitPhoto;
use Museum\Domain\ExhibitRepository;
use PDO;

/** Хранилище экспонатов и их фотографий в PostgreSQL (через PDO). */
final class PdoExhibitRepository implements ExhibitRepository
{
    private const COLUMNS = 'id, title, type, description, age_period, find_place, hall,
                             model_path, model_format, model_credit, is_featured';

    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAll(): array
    {
        // Значения от пользователя в запрос не попадают, поэтому здесь prepare не нужен
        $rows = $this->pdo->query(
            'SELECT ' . self::COLUMNS . ' FROM exhibits ORDER BY is_featured DESC, title'
        )->fetchAll();
        $photos = $this->loadPhotos(null);

        return array_map(
            fn (array $row): Exhibit => $this->toExhibit($row, $photos[(int) $row['id']] ?? []),
            $rows
        );
    }

    public function findById(int $id): ?Exhibit
    {
        // Номер приходит из адреса страницы, поэтому передаём его подготовленным запросом
        $stmt = $this->pdo->prepare('SELECT ' . self::COLUMNS . ' FROM exhibits WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch();
        if ($row === false) {
            return null;
        }

        return $this->toExhibit($row, $this->loadPhotos($id)[$id] ?? []);
    }

    /**
     * Фотографии всех экспонатов (null) или одного, сгруппированные по номеру экспоната.
     *
     * @return array<int, list<ExhibitPhoto>>
     */
    private function loadPhotos(?int $exhibitId): array
    {
        $sql = 'SELECT id, exhibit_id, path, caption, credit FROM exhibit_photos';
        if ($exhibitId === null) {
            $rows = $this->pdo->query($sql . ' ORDER BY exhibit_id, sort_order, id')->fetchAll();
        } else {
            $stmt = $this->pdo->prepare($sql . ' WHERE exhibit_id = :id ORDER BY sort_order, id');
            $stmt->bindValue(':id', $exhibitId, PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll();
        }

        $result = [];
        foreach ($rows as $row) {
            $result[(int) $row['exhibit_id']][] = new ExhibitPhoto((int) $row['id'], $row['path'], $row['caption'], $row['credit']);
        }

        return $result;
    }

    /**
     * @param array<string, mixed> $row
     * @param list<ExhibitPhoto> $photos
     */
    private function toExhibit(array $row, array $photos): Exhibit
    {
        return new Exhibit(
            (int) $row['id'],
            $row['title'],
            $row['type'],
            $row['description'],
            $row['age_period'],
            $row['find_place'],
            $row['hall'],
            $photos,
            $row['model_path'],
            $row['model_format'],
            $row['model_credit'],
            in_array($row['is_featured'], [true, 't', 'true', 1, '1'], true),
        );
    }
}
