<?php
/** @var Museum\Domain\Exhibit $exhibit */

$facts = [
    'Тип' => Museum\Presentation\ExhibitTypeLabels::of($exhibit->type),
    'Возраст, период' => $exhibit->agePeriod,
    'Место находки' => $exhibit->findPlace,
    'Зал' => $exhibit->hall,
];
?>
<nav class="breadcrumbs" aria-label="Путь по сайту">
    <a href="/exhibits">Экспонаты</a> <span aria-hidden="true">/</span> <span><?= e($exhibit->title) ?></span>
</nav>

<article class="exhibit">
    <h1><?= e($exhibit->title) ?></h1>

    <div class="exhibit-layout">
        <div class="exhibit-media">
            <?php if ($exhibit->photoPath): ?>
                <img class="exhibit-photo" src="/uploads/<?= e($exhibit->photoPath) ?>" alt="<?= e($exhibit->title) ?>">
            <?php else: ?>
                <div class="exhibit-photo exhibit-photo--empty" aria-hidden="true">Фото нет</div>
            <?php endif; ?>
        </div>

        <div class="exhibit-info">
            <p class="lead"><?= nl2br(e($exhibit->description)) ?></p>
            <dl class="facts">
                <?php foreach ($facts as $label => $value): ?>
                    <?php if ($value !== null && $value !== ''): ?>
                        <dt><?= e($label) ?></dt>
                        <dd><?= e($value) ?></dd>
                    <?php endif; ?>
                <?php endforeach; ?>
            </dl>
        </div>
    </div>

    <?php if ($exhibit->hasModel()): ?>
        <section class="model-section">
            <h2>3D-модель</h2>
            <div id="model-viewer" class="model-viewer"
                 data-model-url="/uploads/<?= e($exhibit->modelPath) ?>"
                 data-model-format="<?= e($exhibit->modelFormat) ?>">
                <p>Просмотр 3D-модели будет подключён на следующем шаге.</p>
            </div>
        </section>
    <?php endif; ?>
</article>

<p class="more"><a href="/exhibits">← Все экспонаты</a></p>
