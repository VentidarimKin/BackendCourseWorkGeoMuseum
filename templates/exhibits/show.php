<?php
/** @var Museum\Domain\Exhibit $exhibit */

$facts = [
    'Тип' => Museum\Presentation\ExhibitTypeLabels::of($exhibit->type),
    'Возраст, период' => $exhibit->agePeriod,
    'Где встречается' => $exhibit->findPlace,
    'Зал музея' => $exhibit->hall,
];
?>
<nav class="breadcrumbs" aria-label="Путь по сайту">
    <a href="/exhibits">Экспонаты</a> <span aria-hidden="true">/</span> <span><?= e($exhibit->title) ?></span>
</nav>

<article class="exhibit">
    <h1><?= e($exhibit->title) ?></h1>

    <?php if ($exhibit->photos !== []): ?>
        <?php
        $photos = $exhibit->photos;
        $altBase = $exhibit->title;
        require __DIR__ . '/../partials/carousel.php';
        $credits = array_unique(array_filter(array_map(static fn ($p): ?string => $p->credit, $photos)));
        ?>
        <?php if ($credits !== []): ?>
            <p class="meta credit">Фото: <?= e(implode('; ', $credits)) ?></p>
        <?php endif; ?>
    <?php else: ?>
        <div class="exhibit-photo exhibit-photo--empty" aria-hidden="true">Фото нет</div>
    <?php endif; ?>

    <section class="exhibit-info">
        <p class="lead"><?= nl2br(e($exhibit->description)) ?></p>
        <dl class="facts">
            <?php foreach ($facts as $label => $value): ?>
                <?php if ($value !== null && $value !== ''): ?>
                    <dt><?= e($label) ?></dt>
                    <dd><?= e($value) ?></dd>
                <?php endif; ?>
            <?php endforeach; ?>
        </dl>
    </section>

    <?php if ($exhibit->hasModel()): ?>
        <section class="model-section">
            <h2>3D-модель</h2>
            <div id="model-viewer" class="model-viewer"
                 data-model-url="<?= e(public_url($exhibit->modelPath)) ?>"
                 data-model-format="<?= e($exhibit->modelFormat) ?>">
                <p class="model-viewer-status">Загрузка 3D-модели…</p>
            </div>
            <noscript><p class="meta">Для просмотра 3D-модели нужен включённый JavaScript.</p></noscript>
            <p class="meta">Перетащите модель мышью, чтобы повернуть. Приближение: кнопки «+» и «−»
                или колесо мыши с зажатой клавишей Ctrl. Обычная прокрутка листает страницу.</p>
            <?php if ($exhibit->modelCredit): ?>
                <p class="meta credit">3D-модель: <?= e($exhibit->modelCredit) ?></p>
            <?php endif; ?>
        </section>
        <script type="importmap">
        {
            "imports": {
                "three": "/assets/vendor/three/build/three.module.js",
                "three/addons/": "/assets/vendor/three/examples/jsm/"
            }
        }
        </script>
        <script type="module" src="/assets/js/model-viewer.js"></script>
    <?php endif; ?>
</article>

<p class="more"><a href="/exhibits">← Все экспонаты</a></p>
