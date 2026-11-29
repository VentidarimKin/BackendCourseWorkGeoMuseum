<?php
/** @var list<Museum\Domain\Exhibit> $featured */
/** @var list<Museum\Domain\NewsItem> $events */
/** @var array<string, mixed> $museum */
?>
<section class="hero">
    <h1><?= e($museum['name']) ?></h1>
    <p class="lead">Минералы, горные породы и окаменелости Урала, России и всего мира.
        Музей основан в <?= (int) $museum['founded_year'] ?> году.
        <a href="/about">Подробнее о музее</a></p>
    <p class="hero-actions">
        <a class="btn btn--primary" href="/tickets">Билеты</a>
        <a class="btn" href="/exhibits">Экспонаты</a>
        <a class="btn" href="/visit">Как нас найти</a>
    </p>
</section>

<?php if ($featured !== []): ?>
    <section class="home-section">
        <h2>Из коллекции</h2>
        <div class="cards">
            <?php foreach ($featured as $item): ?>
                <?php require __DIR__ . '/partials/exhibit_card.php'; ?>
            <?php endforeach; ?>
        </div>
        <p class="more"><a href="/exhibits">Все экспонаты</a></p>
    </section>
<?php endif; ?>

<?php if ($events !== []): ?>
    <section class="home-section">
        <h2>Ближайшие события</h2>
        <div class="news-list">
            <?php foreach ($events as $item): ?>
                <article class="news-item">
                    <p class="meta">
                        <span class="badge badge--event"><?= e(Museum\Presentation\NewsKindLabels::of($item->kind)) ?></span>
                        <time datetime="<?= e($item->date->format('Y-m-d')) ?>"><?= e(ru_date($item->date)) ?></time>
                    </p>
                    <h3><?= e($item->title) ?></h3>
                    <p><?= e(excerpt($item->body, 160)) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
        <p class="more"><a href="/news">Все новости и события</a></p>
    </section>
<?php endif; ?>
