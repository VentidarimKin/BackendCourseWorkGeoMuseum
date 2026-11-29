<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Вид билета с ценой. Цена хранится строкой, как её отдаёт база (например, «300.00»). */
final class TicketType
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $price,
        public readonly ?string $description,
    ) {
    }
}
