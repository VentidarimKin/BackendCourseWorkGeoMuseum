<?php /** @var list<Museum\Domain\Exhibit> $exhibits */ ?>
<h1>Добро пожаловать в Геологический музей</h1>
<p>Здесь собрана небольшая подборка экспонатов нашей коллекции.</p>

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
