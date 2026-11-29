<?php /** @var Museum\Domain\Exhibit $item */ ?>
<?php $cover = $item->coverPhoto(); ?>
<article class="card">
    <a class="card-link" href="/exhibits/<?= (int) $item->id ?>">
        <?php if ($cover !== null): ?>
            <img class="card-photo" src="<?= e(public_url($cover->path)) ?>" alt="<?= e($cover->caption ?? $item->title) ?>" loading="lazy">
        <?php else: ?>
            <div class="card-photo card-photo--empty" aria-hidden="true">Фото нет</div>
        <?php endif; ?>
        <h3><?= e($item->title) ?></h3>
    </a>
    <p class="meta"><?= e(Museum\Presentation\ExhibitTypeLabels::of($item->type)) ?></p>
    <p><?= e(excerpt($item->description)) ?></p>
    <?php if ($item->hasModel()): ?>
        <p class="badge">Есть 3D-модель</p>
    <?php endif; ?>
</article>
