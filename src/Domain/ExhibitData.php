<?php

declare(strict_types=1);

namespace Museum\Domain;

/**
 * Данные экспоната для создания и изменения: то же, что в Exhibit, но без номера и списка фотографий,
 * потому что их назначает хранилище.
 */
final class ExhibitData
{
    /** Допустимые значения типа экспоната. */
    public const TYPES = ['mineral', 'rock', 'fossil', 'meteorite'];

    public function __construct(
        public readonly string $title,
        public readonly string $type,
        public readonly string $description,
        public readonly ?string $agePeriod,
        public readonly ?string $findPlace,
        public readonly ?string $hall,
        public readonly ?string $modelPath,
        public readonly ?string $modelFormat,
        public readonly ?string $modelCredit,
        public readonly bool $isFeatured,
    ) {
    }

    /** Копия с другой моделью (после загрузки нового файла модели). */
    public function withModel(?string $path, ?string $format): self
    {
        return new self(
            $this->title, $this->type, $this->description, $this->agePeriod, $this->findPlace,
            $this->hall, $path, $format, $this->modelCredit, $this->isFeatured
        );
    }

    /**
     * Список ошибок в данных на русском языке; пустой список означает, что данные корректны.
     * Ограничения длины совпадают с ограничениями столбцов в базе данных.
     *
     * @return list<string>
     */
    public function errors(): array
    {
        $errors = [];
        if (trim($this->title) === '') {
            $errors[] = 'Укажите название экспоната.';
        } elseif (mb_strlen($this->title) > 200) {
            $errors[] = 'Название не должно быть длиннее 200 символов.';
        }
        if (!in_array($this->type, self::TYPES, true)) {
            $errors[] = 'Выберите тип экспоната из списка.';
        }
        if (trim($this->description) === '') {
            $errors[] = 'Добавьте описание экспоната.';
        }
        $limited = [
            ['Возраст, период', $this->agePeriod, 200],
            ['Место находки', $this->findPlace, 200],
            ['Зал', $this->hall, 100],
            ['Авторство модели', $this->modelCredit, 300],
        ];
        foreach ($limited as [$name, $value, $max]) {
            if ($value !== null && mb_strlen($value) > $max) {
                $errors[] = "Поле «{$name}» не должно быть длиннее {$max} символов.";
            }
        }

        return $errors;
    }
}
