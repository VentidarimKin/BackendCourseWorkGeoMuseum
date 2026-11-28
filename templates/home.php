<?php /** @var list<Museum\Domain\Exhibit> $exhibits */ /** @var array<string, string> $typeLabels */ ?>
<h1>Добро пожаловать в Геологический музей</h1>
<p>Здесь собрана небольшая подборка экспонатов нашей коллекции.</p>

<h2>Экспонаты</h2>
<?php if ($exhibits === []): ?>
    <p>Экспонаты пока не добавлены.</p>
<?php else: ?>
    <div class="cards">
        <?php foreach ($exhibits as $item): ?>
            <article class="card">
                <h3><?= e($item->title) ?></h3>
                <p class="meta"><?= e($typeLabels[$item->type] ?? $item->type) ?><?php if ($item->findPlace): ?>, <?= e($item->findPlace) ?><?php endif; ?></p>
                <p><?= e($item->description) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
