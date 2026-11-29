<?php
/** @var list<Museum\Domain\ExhibitPhoto> $photos */
/** @var string $altBase */
$count = count($photos);
?>
<div class="carousel" data-carousel>
    <div class="carousel-track" tabindex="0" role="group" aria-label="Фотографии">
        <?php foreach ($photos as $index => $photo): ?>
            <figure class="carousel-slide">
                <img src="<?= e(public_url($photo->path)) ?>"
                     alt="<?= e($photo->caption ?? ($altBase . ', фото ' . ($index + 1))) ?>"
                     <?= $index > 0 ? 'loading="lazy"' : '' ?>>
            </figure>
        <?php endforeach; ?>
    </div>
    <?php if ($count > 1): ?>
        <button class="carousel-btn carousel-btn--prev" type="button" aria-label="Предыдущее фото">&#8249;</button>
        <button class="carousel-btn carousel-btn--next" type="button" aria-label="Следующее фото">&#8250;</button>
        <p class="carousel-counter" aria-live="polite">1 / <?= $count ?></p>
    <?php endif; ?>
</div>
<script src="/assets/js/carousel.js" defer></script>
