<?php

declare(strict_types=1);

namespace Museum\Presentation;

use Museum\Domain\Admin;

/**
 * Вход администратора на сессиях PHP. Сессия запускается только при обращении к разделу управления,
 * поэтому обычные посетители cookie сессии не получают.
 */
final class AdminSession
{
    public function isAuthenticated(): bool
    {
        $this->start();

        return isset($_SESSION['admin_id']);
    }

    public function login(): ?string
    {
        $this->start();

        return isset($_SESSION['admin_login']) ? (string) $_SESSION['admin_login'] : null;
    }

    public function signIn(Admin $admin): void
    {
        $this->start();
        // Новый идентификатор выдаётся до записи данных входа: защита от подмены сессии
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $admin->id;
        $_SESSION['admin_login'] = $admin->login;
    }

    public function signOut(): void
    {
        $this->start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', ['expires' => time() - 3600, 'path' => $p['path'], 'domain' => $p['domain'],
                'secure' => $p['secure'], 'httponly' => $p['httponly'], 'samesite' => $p['samesite'] ?: 'Lax']);
        }
        session_destroy();
    }

    /** Маркер для скрытого поля формы; создаётся один раз за сессию. */
    public function csrfToken(): string
    {
        $this->start();
        if (!isset($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['csrf'];
    }

    public function checkCsrf(?string $token): bool
    {
        $this->start();

        return $token !== null && isset($_SESSION['csrf']) && hash_equals((string) $_SESSION['csrf'], $token);
    }

    /** Сообщение, которое будет показано на следующей странице один раз. */
    public function flash(string $message): void
    {
        $this->start();
        $_SESSION['flash'] = $message;
    }

    public function pullFlash(): ?string
    {
        $this->start();
        $message = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        return $message === null ? null : (string) $message;
    }

    private function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        session_start([
            'use_strict_mode' => 1,       // сервер не принимает идентификатор сессии, которого сам не выдавал
            'cookie_httponly' => 1,       // скрипты на странице не видят cookie сессии
            'cookie_samesite' => 'Lax',
        ]);
    }
}
