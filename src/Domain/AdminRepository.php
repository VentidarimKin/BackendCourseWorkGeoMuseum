<?php

declare(strict_types=1);

namespace Museum\Domain;

/** Порт хранилища администраторов. */
interface AdminRepository
{
    public function findByLogin(string $login): ?Admin;
}
