<?php /** @var list<Museum\Domain\Exhibit> $exhibits */
/** @var array<string, mixed> $museum */ ?>
<h1><?= e($museum['name']) ?></h1>
<p class="lead">Минералы, горные породы и окаменелости Урала, России и всего мира. Музей основан в <?= (int) $museum['founded_year'] ?> году.
    <a href="/about">Подробнее о музее</a></p>

<h2>Экспонаты</h2>
<?php if ($exhibits === []): ?>
    <p>Экспонаты пока не добавлены.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($exhibits as $item): ?>
            <?php require __DIR__ . '/partials/exhibit_card.php'; ?>
        <?php endforeach; ?>
    </div>
    <p class="more"><a href="/exhibits">Все экспонаты</a></p>
<?php endif; ?>
