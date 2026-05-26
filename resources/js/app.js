import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import focus from '@alpinejs/focus';

Alpine.plugin(collapse);
Alpine.plugin(focus);

window.Alpine = Alpine;
Alpine.start();

const io = new IntersectionObserver(
    (entries) => {
        for (const e of entries) {
            if (e.isIntersecting) {
                e.target.classList.add('is-visible');
                io.unobserve(e.target);
            }
        }
    },
    { threshold: 0.15, rootMargin: '0px 0px -60px 0px' }
);

const observeReveals = () => {
    document.querySelectorAll('.reveal, .reveal-stagger').forEach((el) => {
        if (!el.dataset.revealBound) {
            io.observe(el);
            el.dataset.revealBound = '1';
        }
    });
};

document.addEventListener('DOMContentLoaded', observeReveals);
document.addEventListener('alpine:initialized', observeReveals);

