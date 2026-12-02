<?php
/** @var string $content */
/** @var string $title */
/** @var array<string, mixed> $museum */

// Пункты меню. Новые страницы добавляются сюда по мере появления.
// Переход на главную страницу выполняет название музея слева в шапке.
$menu = [
    '/exhibits' => 'Экспонаты',
    '/tickets' => 'Билеты',
    '/news' => 'Новости',
    '/visit' => 'Посетителям',
    '/about' => 'О музее',
];
$currentPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$isActive = static fn (string $href): bool => $href === '/'
    ? $currentPath === '/'
    : ($currentPath === $href || str_starts_with($currentPath, $href . '/'));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="header-inner">
        <a class="logo" href="/" aria-label="На главную"><?= e($museum['short_name']) ?></a>
        <nav class="main-nav" aria-label="Основное меню">
            <?php foreach ($menu as $href => $label): ?>
                <a href="<?= e($href) ?>"<?= $isActive($href) ? ' class="active" aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?= $content ?>
</main>
<footer class="site-footer">
    <p><?= e($museum['name']) ?></p>
    <p>Учебный проект. Данные демонстрационные.</p>
    <p><a href="/admin/login">Вход для сотрудников</a></p>
</footer>
</body>
</html>
