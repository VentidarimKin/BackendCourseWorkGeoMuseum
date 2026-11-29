<?php /** @var list<Museum\Domain\NewsItem> $news */ ?>
<h1>Новости и события</h1>

<?php if ($news === []): ?>
    <p>Новостей пока нет.</p>
<?php else: ?>
    <div class="news-list">
        <?php foreach ($news as $item): ?>
            <article class="news-item">
                <p class="meta">
                    <span class="badge<?= $item->isEvent() ? ' badge--event' : '' ?>"><?= e(Museum\Presentation\NewsKindLabels::of($item->kind)) ?></span>
                    <time datetime="<?= e($item->date->format('Y-m-d')) ?>"><?= e(ru_date($item->date)) ?></time>
                </p>
                <h2><?= e($item->title) ?></h2>
                <p><?= nl2br(e($item->body)) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
