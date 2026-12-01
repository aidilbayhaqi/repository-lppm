// Scroll reveal, number count-up, and click ripple. Everything degrades to the
// static page when JS is off or the visitor prefers reduced motion.
const motionAllowed = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const numberFormat = new Intl.NumberFormat('id-ID');

const countUp = (element) => {
    const target = Number(element.dataset.count);
    if (!Number.isFinite(target) || target <= 0) return;
    const duration = Math.min(1100, 500 + target / 4);
    const start = performance.now();
    const step = (now) => {
        const progress = Math.min(1, (now - start) / duration);
        const eased = 1 - (1 - progress) ** 3;
        element.textContent = numberFormat.format(Math.round(target * eased));
        if (progress < 1) requestAnimationFrame(step);
    };
    element.textContent = '0';
    requestAnimationFrame(step);
};

const revealTargets = document.querySelectorAll('[data-reveal], [data-reveal-group]');
document.querySelectorAll('[data-reveal-group]').forEach((group) => {
    [...group.children].forEach((child, index) => child.style.setProperty('--reveal-index', String(Math.min(index, 8))));
});

if (!motionAllowed || !('IntersectionObserver' in window)) {
    revealTargets.forEach((element) => element.classList.add('is-revealed'));
} else {
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add('is-revealed');
            revealObserver.unobserve(entry.target);
        });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    revealTargets.forEach((element) => revealObserver.observe(element));

    const countObserver = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            countUp(entry.target);
            countObserver.unobserve(entry.target);
        });
    }, { threshold: 0.6 });
    document.querySelectorAll('[data-count]').forEach((element) => countObserver.observe(element));

    document.addEventListener('pointerdown', (event) => {
        const button = event.target.closest('.button');
        if (!button || button.disabled || event.button !== 0) return;
        const rect = button.getBoundingClientRect();
        const ripple = document.createElement('span');
        ripple.className = 'ripple';
        ripple.style.left = `${event.clientX - rect.left}px`;
        ripple.style.top = `${event.clientY - rect.top}px`;
        button.append(ripple);
        ripple.addEventListener('animationend', () => ripple.remove(), { once: true });
    });
}
