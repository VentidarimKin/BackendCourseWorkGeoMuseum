<?php /** @var Museum\Domain\Exhibit $item */ ?>
<article class="card">
    <a class="card-link" href="/exhibits/<?= (int) $item->id ?>">
        <?php if ($item->photoPath): ?>
            <img class="card-photo" src="/uploads/<?= e($item->photoPath) ?>" alt="<?= e($item->title) ?>" loading="lazy">
        <?php else: ?>
            <div class="card-photo card-photo--empty" aria-hidden="true">Фото нет</div>
        <?php endif; ?>
        <h3><?= e($item->title) ?></h3>
    </a>
    <p class="meta"><?= e(Museum\Presentation\ExhibitTypeLabels::of($item->type)) ?><?php if ($item->findPlace): ?>, <?= e($item->findPlace) ?><?php endif; ?></p>
    <p><?= e(excerpt($item->description)) ?></p>
    <?php if ($item->hasModel()): ?>
        <p class="badge">Есть 3D-модель</p>
    <?php endif; ?>
</article>
