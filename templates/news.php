<?php
/** @var list<Museum\Domain\NewsItem> $news */
/** @var int $page */
/** @var int $totalPages */
?>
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

    <?php if ($totalPages > 1): ?>
        <nav class="pagination" aria-label="Страницы новостей">
            <?php if ($page > 1): ?>
                <a href="/news?page=<?= $page - 1 ?>" rel="prev">← Назад</a>
            <?php else: ?>
                <span class="is-disabled" aria-disabled="true">← Назад</span>
            <?php endif; ?>

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <?php if ($i === $page): ?>
                    <span class="is-current" aria-current="page"><?= $i ?></span>
                <?php else: ?>
                    <a href="/news?page=<?= $i ?>"><?= $i ?></a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($page < $totalPages): ?>
                <a href="/news?page=<?= $page + 1 ?>" rel="next">Вперёд →</a>
            <?php else: ?>
                <span class="is-disabled" aria-disabled="true">Вперёд →</span>
            <?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>
