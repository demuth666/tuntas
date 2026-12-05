function initHeroAperture() {
    const hero = document.querySelector('[data-hero-section]');
    const aperture = document.querySelector('[data-hero-aperture]');

    if (!hero || !aperture) {
        document.documentElement.classList.remove('hero-intro-pending');
        return;
    }

    if (hero.dataset.heroInit === '1') {
        return;
    }
    hero.dataset.heroInit = '1';

    if (window.__tuntasIntroTimer) {
        window.clearTimeout(window.__tuntasIntroTimer);
        window.__tuntasIntroTimer = null;
    }

    const header = document.querySelector('[data-hero-header]');
    const items = [...hero.querySelectorAll('[data-hero-item]')];
    const preview = hero.querySelector('[data-hero-preview]');
    const ease = 'cubic-bezier(0.22, 1, 0.36, 1)';
    const svgBaseSize = 2620;

    const getRestScale = () => {
        const vw = window.innerWidth;
        return (vw >= 768 ? 262 : 200) / svgBaseSize;
    };

    const getTargetScale = () => {
        const vw = window.innerWidth;
        const targetPx = vw >= 768 ? vw * 2.15 : vw * 4.8;
        return targetPx / svgBaseSize;
    };

    const getScrollScale = () => {
        const base = getTargetScale();
        const heroHeight = hero.offsetHeight || window.innerHeight;
        const end = window.innerWidth >= 768 ? heroHeight * 0.85 : heroHeight * 0.45;
        const progress = Math.min(1, Math.max(0, window.scrollY / Math.max(1, end)));
        return base + progress * base * 1.6;
    };

    const revealImmediately = () => {
        aperture.classList.add('is-expanded');
        aperture.style.opacity = '1';
        aperture.style.transform = `scale(${getScrollScale().toFixed(4)})`;

        [header, ...items, preview].filter(Boolean).forEach((el) => {
            el.style.opacity = '1';
            el.style.transform = 'none';
        });

        document.documentElement.classList.remove('hero-intro-pending');
    };

    let introFinished = false;
    let currentScale = getTargetScale();
    let desiredScale = currentScale;
    let rafId = 0;

    const tickScrollScale = () => {
        rafId = 0;
        if (!introFinished) return;

        desiredScale = getScrollScale();
        const diff = desiredScale - currentScale;
        if (Math.abs(diff) < 0.0005) {
            currentScale = desiredScale;
            aperture.style.transform = `scale(${currentScale.toFixed(4)})`;
            return;
        }

        currentScale += diff * 0.16;
        aperture.style.transform = `scale(${currentScale.toFixed(4)})`;
        rafId = window.requestAnimationFrame(tickScrollScale);
    };

    const scheduleScrollUpdate = () => {
        if (!introFinished) return;
        if (!rafId) {
            rafId = window.requestAnimationFrame(tickScrollScale);
        }
    };

    window.addEventListener('scroll', scheduleScrollUpdate, { passive: true });
    window.addEventListener(
        'resize',
        () => {
            if (!introFinished) return;
            currentScale = getScrollScale();
            aperture.style.transform = `scale(${currentScale.toFixed(4)})`;
        },
        { passive: true },
    );

    if (window.scrollY > 120 || typeof aperture.animate !== 'function') {
        revealImmediately();
        introFinished = true;
        return;
    }

    const animateIn = (el, fromTransform, duration, delay = 0) => {
        if (!el) return Promise.resolve();
        const anim = el.animate(
            [
                { opacity: 0, transform: fromTransform },
                { opacity: 1, transform: 'translate3d(0, 0, 0)' },
            ],
            { duration, delay, easing: ease, fill: 'forwards' },
        );
        return anim.finished.then(() => {
            el.style.opacity = '1';
            el.style.transform = 'none';
            anim.cancel();
        });
    };

    const runIntro = async () => {
        await new Promise((resolve) =>
            window.requestAnimationFrame(() => window.requestAnimationFrame(resolve)),
        );

        const restScale = getRestScale();
        const phase1 = aperture.animate(
            [
                { opacity: 0, transform: `scale(${(restScale * 0.45).toFixed(4)}) rotate(45deg)` },
                { opacity: 1, transform: `scale(${restScale.toFixed(4)}) rotate(0deg)` },
            ],
            { duration: 500, easing: ease, fill: 'forwards' },
        );

        await phase1.finished;
        aperture.style.opacity = '1';
        aperture.style.transform = `scale(${restScale.toFixed(4)}) rotate(0deg)`;
        phase1.cancel();

        await new Promise((resolve) => window.setTimeout(resolve, 360));

        aperture.classList.add('is-expanded');
        const targetScale = getScrollScale();
        currentScale = targetScale;

        const phase2 = aperture.animate(
            [
                { transform: `scale(${restScale.toFixed(4)}) rotate(0deg)` },
                { transform: `scale(${targetScale.toFixed(4)}) rotate(0deg)` },
            ],
            { duration: 720, easing: ease, fill: 'forwards' },
        );

        const uiReveals = [
            animateIn(header, 'translate3d(0, -16px, 0)', 520, 60),
            ...items.map((el, index) => animateIn(el, 'translate3d(0, 22px, 0)', 560, 40 + index * 70)),
            animateIn(preview, 'translate3d(0, 28px, 0)', 640, 200),
        ];

        await Promise.all([phase2.finished, ...uiReveals]);

        aperture.style.transform = `scale(${getScrollScale().toFixed(4)})`;
        phase2.cancel();
        document.documentElement.classList.remove('hero-intro-pending');
        introFinished = true;
        scheduleScrollUpdate();
    };

    runIntro().catch(() => {
        revealImmediately();
        introFinished = true;
    });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initHeroAperture, { once: true });
} else {
    initHeroAperture();
}
