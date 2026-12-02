<?php

declare(strict_types=1);

namespace Museum\Application;

use InvalidArgumentException;
use Museum\Domain\ExhibitData;
use Museum\Domain\ExhibitRepository;
use RuntimeException;

/** Сценарий: создать экспонат или изменить существующий вместе с загруженными файлами. */
final class SaveExhibit
{
    public function __construct(
        private readonly ExhibitRepository $exhibits,
        private readonly FileStorage $files,
    ) {
    }

    /**
     * @param int|null $id номер изменяемого экспоната; null означает создание нового
     * @param list<UploadedFile> $photos новые фотографии (добавляются после имеющихся)
     * @return int номер экспоната
     * @throws UploadRejected если один из файлов не принят; тогда данные экспоната не записываются
     */
    public function execute(?int $id, ExhibitData $data, ?UploadedFile $model, array $photos, ?string $photoCredit): int
    {
        if ($data->errors() !== []) {
            throw new InvalidArgumentException('Данные экспоната содержат ошибки.');
        }

        $existing = null;
        if ($id !== null) {
            $existing = $this->exhibits->findById($id);
            if ($existing === null) {
                throw new RuntimeException('Экспонат не найден.');
            }
        }

        // Сначала сохраняются файлы: если хотя бы один не принят, база не меняется
        $savedPaths = [];
        try {
            $newModel = $model === null ? null : $this->files->saveModel($model);
            if ($newModel !== null) {
                $savedPaths[] = $newModel->path;
            }
            $photoPaths = [];
            foreach ($photos as $photo) {
                $path = $this->files->saveImage($photo);
                $savedPaths[] = $path;
                $photoPaths[] = $path;
            }

            if ($newModel !== null) {
                $data = $data->withModel($newModel->path, $newModel->format);
            } elseif ($existing !== null) {
                $data = $data->withModel($existing->modelPath, $existing->modelFormat);   // модель остаётся прежней
            }

            if ($id === null) {
                $newId = $this->exhibits->create($data, $photoPaths, $photoCredit);
            } else {
                $this->exhibits->update($id, $data, $photoPaths, $photoCredit);
                $newId = $id;
            }
        } catch (\Throwable $error) {
            foreach ($savedPaths as $path) {   // не оставляем на диске файлы, которые не попали в базу
                $this->files->delete($path);
            }
            throw $error;
        }

        // Прежняя модель заменена новой: старый файл больше не нужен
        if ($existing !== null && $newModel !== null && $existing->modelPath !== null) {
            $this->files->delete($existing->modelPath);
        }

        return $newId;
    }
}
