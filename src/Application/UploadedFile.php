<?php

declare(strict_types=1);

namespace Museum\Application;

/** Файл, загруженный через форму: описание из массива $_FILES, не зависящее от веб-среды. */
final class UploadedFile
{
    public function __construct(
        public readonly string $name,
        public readonly string $tmpPath,
        public readonly int $size,
        public readonly int $error,
    ) {
    }
}
