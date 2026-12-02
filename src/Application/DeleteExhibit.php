<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\ExhibitRepository;

/** Сценарий: удалить экспонат вместе с его файлами. */
final class DeleteExhibit
{
    public function __construct(
        private readonly ExhibitRepository $exhibits,
        private readonly FileStorage $files,
    ) {
    }

    /** Возвращает false, если экспоната с таким номером нет. */
    public function execute(int $id): bool
    {
        $exhibit = $this->exhibits->findById($id);
        if ($exhibit === null || !$this->exhibits->delete($id)) {
            return false;
        }

        foreach ($exhibit->photos as $photo) {
            $this->files->delete($photo->path);
        }
        if ($exhibit->modelPath !== null) {
            $this->files->delete($exhibit->modelPath);
        }

        return true;
    }
}
