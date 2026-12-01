<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Экспонат музея: минерал, горная порода, окаменелость или метеорит (сущность предметной области). */
final class Exhibit
{
    /**
     * @param list<ExhibitPhoto> $photos фотографии в порядке показа
     */
    public function __construct(
        public readonly int $id,
        public readonly string $title,
        public readonly string $type,
        public readonly string $description,
        public readonly ?string $agePeriod,
        public readonly ?string $findPlace,
        public readonly ?string $hall,
        public readonly array $photos,
        public readonly ?string $modelPath,
        public readonly ?string $modelFormat,
        public readonly ?string $modelCredit,
        public readonly bool $isFeatured,
    ) {
    }

    /** Первая фотография служит обложкой в списках. */
    public function coverPhoto(): ?ExhibitPhoto
    {
        return $this->photos[0] ?? null;
    }

    public function hasModel(): bool
    {
        return $this->modelPath !== null;
    }
}
