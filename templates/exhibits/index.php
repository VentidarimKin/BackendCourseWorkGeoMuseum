<?php /** @var list<Museum\Domain\Exhibit> $exhibits */ ?>
<h1>Экспонаты</h1>
<p>Подборка экспонатов нашей коллекции. Выберите экспонат, чтобы прочитать о нём подробнее.</p>

<?php if ($exhibits === []): ?>
    <p>Экспонаты пока не добавлены.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($exhibits as $item): ?>
            <?php require __DIR__ . '/../partials/exhibit_card.php'; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
