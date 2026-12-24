<?php

declare(strict_types=1);

namespace Museum\Application;

/** Порт хранилища загруженных файлов. Реализация (запись на диск) находится во внешнем слое. */
interface FileStorage
{
    /**
     * Проверяет и сохраняет фотографию, возвращает путь от корня сайта.
     *
     * @throws UploadRejected
     */
    public function saveImage(UploadedFile $file): string;

    /**
     * Проверяет и сохраняет трёхмерную модель.
     *
     * @throws UploadRejected
     */
    public function saveModel(UploadedFile $file): StoredModel;

    /**
     * Удаляет файл, ранее сохранённый этим хранилищем; другие пути (например, демонстрационные файлы) не трогает.
     * Возвращает true, если файл удалён, отсутствует или не управляется хранилищем, и false при ошибке удаления.
     */
    public function delete(string $path): bool;
}
