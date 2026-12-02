<?php

declare(strict_types=1);

namespace Museum\Infrastructure\Persistence;

use Museum\Domain\Admin;
use Museum\Domain\AdminRepository;
use PDO;

/** Хранилище администраторов в PostgreSQL (через PDO). */
final class PdoAdminRepository implements AdminRepository
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findByLogin(string $login): ?Admin
    {
        // Логин вводит пользователь, поэтому запрос подготовленный
        $stmt = $this->pdo->prepare('SELECT id, login, password_hash FROM admins WHERE login = :login');
        $stmt->bindValue(':login', $login);
        $stmt->execute();
        $row = $stmt->fetch();

        return $row === false ? null : new Admin((int) $row['id'], $row['login'], $row['password_hash']);
    }
}
