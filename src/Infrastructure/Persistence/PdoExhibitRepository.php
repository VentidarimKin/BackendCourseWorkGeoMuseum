<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Persistence;

use Museum\Domain\Exhibit;
use Museum\Domain\ExhibitData;
use Museum\Domain\ExhibitPhoto;
use Museum\Domain\ExhibitRepository;
use PDO;
use PDOStatement;
use Throwable;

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

    public function create(ExhibitData $data, array $photoPaths, ?string $photoCredit): int
    {
        // Экспонат и его фотографии записываются одной транзакцией: либо всё, либо ничего
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'INSERT INTO exhibits (title, type, description, age_period, find_place, hall,
                                       model_path, model_format, model_credit, is_featured)
                 VALUES (:title, :type, :description, :age_period, :find_place, :hall,
                         :model_path, :model_format, :model_credit, :is_featured)
                 RETURNING id'
            );
            $this->bindData($stmt, $data);
            $stmt->execute();
            $id = (int) $stmt->fetchColumn();
            $this->insertPhotos($id, $photoPaths, $photoCredit);
            $this->pdo->commit();

            return $id;
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    public function update(int $id, ExhibitData $data, array $photoPaths, ?string $photoCredit): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                'UPDATE exhibits
                 SET title = :title, type = :type, description = :description, age_period = :age_period,
                     find_place = :find_place, hall = :hall, model_path = :model_path,
                     model_format = :model_format, model_credit = :model_credit, is_featured = :is_featured
                 WHERE id = :id'
            );
            $this->bindData($stmt, $data);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->rowCount() === 0) {
                $this->pdo->rollBack();
                return false;
            }
            $this->insertPhotos($id, $photoPaths, $photoCredit);
            $this->pdo->commit();

            return true;
        } catch (Throwable $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }

    public function delete(int $id): bool
    {
        // Фотографии удаляются базой автоматически (внешний ключ с ON DELETE CASCADE)
        $stmt = $this->pdo->prepare('DELETE FROM exhibits WHERE id = :id');
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function deletePhoto(int $exhibitId, int $photoId): ?string
    {
        // Условие по обоим номерам не даёт удалить фотографию другого экспоната
        $stmt = $this->pdo->prepare(
            'DELETE FROM exhibit_photos WHERE id = :id AND exhibit_id = :exhibit_id RETURNING path'
        );
        $stmt->bindValue(':id', $photoId, PDO::PARAM_INT);
        $stmt->bindValue(':exhibit_id', $exhibitId, PDO::PARAM_INT);
        $stmt->execute();
        $path = $stmt->fetchColumn();

        return $path === false ? null : (string) $path;
    }

    /** Значения передаются отдельно от текста запроса; логическое значение задаётся явно (PARAM_BOOL). */
    private function bindData(PDOStatement $stmt, ExhibitData $data): void
    {
        $stmt->bindValue(':title', $data->title);
        $stmt->bindValue(':type', $data->type);
        $stmt->bindValue(':description', $data->description);
        $stmt->bindValue(':age_period', $data->agePeriod);
        $stmt->bindValue(':find_place', $data->findPlace);
        $stmt->bindValue(':hall', $data->hall);
        $stmt->bindValue(':model_path', $data->modelPath);
        $stmt->bindValue(':model_format', $data->modelFormat);
        $stmt->bindValue(':model_credit', $data->modelCredit);
        $stmt->bindValue(':is_featured', $data->isFeatured, PDO::PARAM_BOOL);
    }

    /**
     * Добавляет фотографии в конец списка: порядок показа задаёт столбец sort_order.
     *
     * @param list<string> $paths
     */
    private function insertPhotos(int $exhibitId, array $paths, ?string $credit): void
    {
        if ($paths === []) {
            return;
        }
        $stmt = $this->pdo->prepare(
            'INSERT INTO exhibit_photos (exhibit_id, path, credit, sort_order)
             VALUES (:exhibit_id, :path, :credit,
                     (SELECT COALESCE(MAX(sort_order), 0) + 1 FROM exhibit_photos WHERE exhibit_id = :same_exhibit_id))'
        );
        foreach ($paths as $path) {
            $stmt->bindValue(':exhibit_id', $exhibitId, PDO::PARAM_INT);
            $stmt->bindValue(':same_exhibit_id', $exhibitId, PDO::PARAM_INT);
            $stmt->bindValue(':path', $path);
            $stmt->bindValue(':credit', $credit);
            $stmt->execute();
        }
    }
}
