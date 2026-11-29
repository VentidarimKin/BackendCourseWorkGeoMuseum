// Карусель фотографий: стрелки по бокам, прокрутка по кругу, плавное перелистывание.
// Без JavaScript фотографии тоже можно листать прокруткой (на телефоне свайпом).
(function () {
    'use strict';

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    document.querySelectorAll('[data-carousel]').forEach(function (root) {
        var track = root.querySelector('.carousel-track');
        var slides = root.querySelectorAll('.carousel-slide');
        var prev = root.querySelector('.carousel-btn--prev');
        var next = root.querySelector('.carousel-btn--next');
        var counter = root.querySelector('.carousel-counter');
        var count = slides.length;

        if (!track || count < 2) {
            return;
        }

        function current() {
            return Math.round(track.scrollLeft / track.clientWidth);
        }

        function goTo(index) {
            track.scrollTo({
                left: index * track.clientWidth,
                behavior: reduceMotion ? 'auto' : 'smooth'
            });
        }

        function step(delta) {
            goTo((current() + delta + count) % count);
        }

        if (prev) { prev.addEventListener('click', function () { step(-1); }); }
        if (next) { next.addEventListener('click', function () { step(1); }); }

        track.addEventListener('keydown', function (event) {
            if (event.key === 'ArrowLeft') { event.preventDefault(); step(-1); }
            if (event.key === 'ArrowRight') { event.preventDefault(); step(1); }
        });

        track.addEventListener('scroll', function () {
            if (counter) {
                counter.textContent = (current() + 1) + ' / ' + count;
            }
        }, { passive: true });
    });
})();
