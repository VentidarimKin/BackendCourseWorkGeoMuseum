<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Storage;

use Museum\Application\FileStorage;
use Museum\Application\StoredModel;
use Museum\Application\UploadedFile;
use Museum\Application\UploadRejected;

/**
 * Хранение загруженных файлов в каталоге public/uploads.
 *
 * Тип файла, который сообщает браузер, PHP не проверяет, поэтому здесь проверяются
 * расширение, размер и содержимое. Файл сохраняется под случайным именем: имя, заданное
 * пользователем, не участвует в пути записи.
 */
final class LocalFileStorage implements FileStorage
{
    private const IMAGE_LIMIT = 5 * 1024 * 1024;
    private const MODEL_LIMIT = 50 * 1024 * 1024;
    private const IMAGE_DIR = 'uploads/photos';
    private const MODEL_DIR = 'uploads/models';
    private const IMAGE_TYPES = [   // расширение => тип изображения по содержимому
        'jpg' => IMAGETYPE_JPEG,
        'jpeg' => IMAGETYPE_JPEG,
        'png' => IMAGETYPE_PNG,
        'webp' => IMAGETYPE_WEBP,
    ];
    private const MODEL_FORMATS = ['glb', 'fbx', 'obj', 'stl'];

    /** @param string $publicDir корень сайта (каталог public) */
    public function __construct(private readonly string $publicDir)
    {
    }

    public function saveImage(UploadedFile $file): string
    {
        $this->checkUpload($file, self::IMAGE_LIMIT);
        $extension = $this->extensionOf($file);
        if (!isset(self::IMAGE_TYPES[$extension])) {
            throw new UploadRejected("Файл «{$file->name}»: фотография должна быть в формате JPG, PNG или WebP.");
        }
        $info = @getimagesize($file->tmpPath);
        if ($info === false || $info[2] !== self::IMAGE_TYPES[$extension]) {
            throw new UploadRejected("Файл «{$file->name}» не является изображением указанного формата.");
        }

        return $this->move($file, self::IMAGE_DIR, $extension === 'jpeg' ? 'jpg' : $extension);
    }

    public function saveModel(UploadedFile $file): StoredModel
    {
        $this->checkUpload($file, self::MODEL_LIMIT);
        $format = $this->extensionOf($file);
        if (!in_array($format, self::MODEL_FORMATS, true)) {
            throw new UploadRejected("Файл «{$file->name}»: модель должна быть в формате GLB, FBX, OBJ или STL.");
        }
        if (!$this->looksLike($format, $file->tmpPath, $file->size)) {
            throw new UploadRejected("Содержимое файла «{$file->name}» не соответствует формату " . strtoupper($format) . '.');
        }

        return new StoredModel($this->move($file, self::MODEL_DIR, $format), $format);
    }

    public function delete(string $path): bool
    {
        // Удаляются только файлы, которые создало это хранилище (случайное имя в каталогах загрузок)
        if (preg_match('#^uploads/(photos|models)/[0-9a-f]{32}\.[a-z]{3,4}$#', $path) !== 1) {
            return true;
        }
        $full = $this->publicDir . '/' . $path;
        if (!is_file($full)) {
            return true;
        }

        return @unlink($full);
    }

    private function checkUpload(UploadedFile $file, int $limit): void
    {
        if ($file->error !== UPLOAD_ERR_OK) {
            $reason = match ($file->error) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'файл больше допустимого размера',
                UPLOAD_ERR_PARTIAL => 'файл загружен не полностью',
                default => 'ошибка загрузки',
            };
            throw new UploadRejected("Файл «{$file->name}» не загружен: {$reason}.");
        }
        if ($file->size <= 0 || $file->size > $limit) {
            $mb = intdiv($limit, 1024 * 1024);
            throw new UploadRejected("Файл «{$file->name}»: размер должен быть больше нуля и не превышать {$mb} МБ.");
        }
        if (!is_uploaded_file($file->tmpPath)) {
            throw new UploadRejected("Файл «{$file->name}» получен не через форму загрузки.");
        }
    }

    private function extensionOf(UploadedFile $file): string
    {
        return strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
    }

    /** Проверка заголовка и базовой структуры файла для заявленного формата 3D-модели. */
    private function looksLike(string $format, string $tmpPath, int $size): bool
    {
        $head = (string) file_get_contents($tmpPath, false, null, 0, 65536);
        switch ($format) {
            case 'glb':
                // GLB v2: 12-байтный заголовок (magic, version, total length) + первый чанк JSON (0x4E4F534A)
                if ($size < 20 || strlen($head) < 20) {
                    return false;
                }
                $header = unpack('a4magic/Vversion/Vlength/VchunkLength/VchunkType', substr($head, 0, 20));
                return is_array($header)
                    && $header['magic'] === 'glTF'
                    && $header['version'] === 2
                    && $header['length'] === $size
                    && $header['chunkType'] === 0x4E4F534A
                    && $header['chunkLength'] > 0
                    && (20 + $header['chunkLength']) <= $size;
            case 'fbx':
                // Двоичный FBX: заголовок Kaydara FBX Binary\x20\x00\x1a\x00 и номер версии (uint32, 7000–7700)
                if (strlen($head) >= 27 && str_starts_with($head, "Kaydara FBX Binary\x20\x00\x1a\x00")) {
                    $ver = unpack('Vversion', substr($head, 23, 4));
                    return is_array($ver) && $ver['version'] >= 7000 && $ver['version'] <= 7700;
                }
                return str_contains(substr($head, 0, 512), '; FBX');
            case 'obj':
                return !str_contains($head, "\0") && preg_match('/^v\s+-?[0-9.]/m', $head) === 1;
            case 'stl':
                if ($size > 84) {   // двоичный STL: 80 байт заголовка, число треугольников и по 50 байт на треугольник
                    $count = unpack('V', substr((string) file_get_contents($tmpPath, false, null, 80, 4)))[1] ?? -1;
                    if ($size === 84 + 50 * $count) {
                        return true;
                    }
                }
                return preg_match('/^\s*solid\b/', $head) === 1 && str_contains($head, 'facet');
        }

        return false;
    }

    private function move(UploadedFile $file, string $dir, string $extension): string
    {
        $target = $this->publicDir . '/' . $dir;
        if (!is_dir($target) && !mkdir($target, 0775, true) && !is_dir($target)) {
            throw new UploadRejected('Не удалось создать каталог для загрузок.');
        }
        $relative = $dir . '/' . bin2hex(random_bytes(16)) . '.' . $extension;
        if (!move_uploaded_file($file->tmpPath, $this->publicDir . '/' . $relative)) {
            throw new UploadRejected("Не удалось сохранить файл «{$file->name}».");
        }

        return $relative;
    }
}
