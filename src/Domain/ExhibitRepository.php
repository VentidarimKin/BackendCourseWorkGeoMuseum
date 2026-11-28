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
}
