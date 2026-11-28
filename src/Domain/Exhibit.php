<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Экспонат музея (сущность предметной области). */
final class Exhibit
{
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $type,
        public readonly string $description,
        public readonly ?string $agePeriod,
        public readonly ?string $findPlace,
        public readonly ?string $hall,
        public readonly ?string $photoPath,
        public readonly ?string $modelPath,
        public readonly ?string $modelFormat,
        public readonly bool $isFeatured,
    ) {
    }

    public function hasModel(): bool
    {
        return $this->modelPath !== null;
    }
}
