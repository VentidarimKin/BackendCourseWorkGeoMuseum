<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Фотография экспоната. Путь задан от корня сайта (каталога public), например assets/demo/amethyst-1.svg. */
final class ExhibitPhoto
{
    public function __construct(
        public readonly int $id,
        public readonly string $path,
        public readonly ?string $caption,
        public readonly ?string $credit = null,
    ) {
    }
}
