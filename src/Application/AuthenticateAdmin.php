<?php

declare(strict_types=1);

namespace Museum\Application;

use Museum\Domain\Admin;
use Museum\Domain\AdminRepository;

/** Сценарий: вход администратора по логину и паролю. */
final class AuthenticateAdmin
{
    public function __construct(private readonly AdminRepository $admins)
    {
    }

    /**
     * Возвращает администратора или null. При неверном логине и при неверном пароле результат один и тот же,
     * чтобы по ответу нельзя было узнать, существует ли такой логин.
     */
    public function execute(string $login, string $password): ?Admin
    {
        $admin = $this->admins->findByLogin($login);

        return ($admin !== null && $admin->verifyPassword($password)) ? $admin : null;
    }
}
