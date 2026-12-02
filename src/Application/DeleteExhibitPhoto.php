<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\ExhibitRepository;

/** Сценарий: удалить одну фотографию экспоната вместе с её файлом. */
final class DeleteExhibitPhoto
{
    public function __construct(
        private readonly ExhibitRepository $exhibits,
        private readonly FileStorage $files,
    ) {
    }

    /** Возвращает false, если у экспоната нет фотографии с таким номером. */
    public function execute(int $exhibitId, int $photoId): bool
    {
        $path = $this->exhibits->deletePhoto($exhibitId, $photoId);
        if ($path === null) {
            return false;
        }
        $this->files->delete($path);   // демонстрационные файлы из assets хранилище не трогает

        return true;
    }
}
