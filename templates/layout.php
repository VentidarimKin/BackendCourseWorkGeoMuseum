<?php /** @var string $content */ /** @var string $title */ ?>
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
    <a class="logo" href="/">Геологический музей</a>
</header>
<main class="container">
    <?= $content ?>
</main>
<footer class="site-footer">
    <p>Учебный проект. Данные демонстрационные.</p>
</footer>
</body>
</html>
