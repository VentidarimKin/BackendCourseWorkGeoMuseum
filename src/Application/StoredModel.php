<?php

declare(strict_types=1);

namespace Museum\Application;

/** Сохранённая модель: путь от корня сайта и формат (glb, fbx, obj или stl). */
final class StoredModel
{
    public function __construct(
        public readonly string $path,
        public readonly string $format,
    ) {
    }
}
