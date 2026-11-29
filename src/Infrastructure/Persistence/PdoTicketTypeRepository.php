<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Persistence;

use Museum\Domain\TicketType;
use Museum\Domain\TicketTypeRepository;
use PDO;

/** Хранилище видов билетов в PostgreSQL (через PDO). */
final class PdoTicketTypeRepository implements TicketTypeRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findAll(): array
    {
        // Значения от пользователя в запрос не попадают, поэтому prepare не нужен
        $rows = $this->pdo->query(
            'SELECT id, name, price, description FROM ticket_types ORDER BY sort_order, id'
        )->fetchAll();

        return array_map(
            static fn (array $row): TicketType => new TicketType(
                (int) $row['id'],
                $row['name'],
                (string) $row['price'],
                $row['description'],
            ),
            $rows
        );
    }
}
