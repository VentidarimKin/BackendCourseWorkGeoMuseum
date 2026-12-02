<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Администратор: сотрудник музея, который управляет содержанием сайта. */
final class Admin
{
    public function __construct(
        public readonly int $id,
        public readonly string $login,
        public readonly string $passwordHash,
    ) {
    }

    /** Проверяет введённый пароль по сохранённому хешу (сам пароль нигде не хранится). */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }
}
