<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\ExhibitRepository;

/** Сценарий: удалить одну фотографию экспоната вместе с её файлом. */
final class DeleteExhibitPhoto
{
    public const STATUS_DELETED = 'deleted';
    public const STATUS_NOT_FOUND = 'not_found';
    public const STATUS_FILE_ERROR = 'file_error';

    public function __construct(
        private readonly ExhibitRepository $exhibits,
        private readonly FileStorage $files,
    ) {
    }

    /**
     * Удаляет запись фотографии из базы и её файл с диска.
     * Возвращает один из статусов: STATUS_DELETED, STATUS_NOT_FOUND или STATUS_FILE_ERROR.
     */
    public function execute(int $exhibitId, int $photoId): string
    {
        $path = $this->exhibits->deletePhoto($exhibitId, $photoId);
        if ($path === null) {
            return self::STATUS_NOT_FOUND;
        }
        $fileDeleted = $this->files->delete($path);   // демонстрационные файлы из assets хранилище не трогает

        return $fileDeleted ? self::STATUS_DELETED : self::STATUS_FILE_ERROR;
    }
}
