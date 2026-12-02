<?php

declare(strict_types=1);

namespace Museum\Domain;

/**
 * Порт хранилища экспонатов. Интерфейс объявлен во внутреннем слое,
 * а реализация (работа с PostgreSQL) находится во внешнем.
 */
interface ExhibitRepository
{
    /** @return list<Exhibit> */
    public function findAll(): array;

    public function findById(int $id): ?Exhibit;

    /**
     * Создаёт экспонат вместе с новыми фотографиями (одной операцией) и возвращает его номер.
     *
     * @param list<string> $photoPaths пути к уже сохранённым файлам фотографий
     */
    public function create(ExhibitData $data, array $photoPaths, ?string $photoCredit): int;

    /**
     * Изменяет экспонат и добавляет новые фотографии после уже имеющихся. Возвращает false, если экспоната нет.
     *
     * @param list<string> $photoPaths
     */
    public function update(int $id, ExhibitData $data, array $photoPaths, ?string $photoCredit): bool;

    /** Удаляет экспонат; его фотографии удаляются вместе с ним. Возвращает false, если экспоната нет. */
    public function delete(int $id): bool;

    /**
     * Удаляет одну фотографию экспоната из базы. Возвращает путь к её файлу или null, если такой фотографии
     * у этого экспоната нет.
     */
    public function deletePhoto(int $exhibitId, int $photoId): ?string;
}
