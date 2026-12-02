import './bootstrap';

const menuButton = document.querySelector('.site-menu-toggle');
const navigation = document.querySelector('.site-nav');
const themeButton = document.querySelector('.theme-toggle');
const themeColor = document.querySelector('meta[name="theme-color"]');

const applyTheme = (theme) => {
    document.documentElement.dataset.theme = theme;
    const isDark = theme === 'dark';
    themeButton?.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} theme`);
    themeButton?.setAttribute('title', `Switch to ${isDark ? 'light' : 'dark'} theme`);
    const label = themeButton?.querySelector('.theme-toggle-label');
    if (label) {
        label.textContent = `${isDark ? 'Light' : 'Dark'} theme`;
    }
    themeColor?.setAttribute('content', isDark ? '#101713' : '#0b3d2b');
};

applyTheme(document.documentElement.dataset.theme === 'dark' ? 'dark' : 'light');

themeButton?.addEventListener('click', () => {
    const nextTheme = document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark';
    localStorage.setItem('tampan-theme', nextTheme);
    applyTheme(nextTheme);
});

menuButton?.addEventListener('click', () => {
    const isOpen = navigation?.classList.toggle('is-open') ?? false;
    menuButton.setAttribute('aria-expanded', String(isOpen));
});

navigation?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
        navigation.classList.remove('is-open');
        menuButton?.setAttribute('aria-expanded', 'false');
    });
});

document.querySelectorAll('[data-member-carousel]').forEach((carousel) => {
    const track = carousel.querySelector('[data-carousel-track]');
    const controls = carousel.querySelectorAll('[data-carousel-step]');

    if (!track || controls.length === 0) {
        return;
    }

    const updateControls = () => {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);

        controls.forEach((button) => {
            const step = Number(button.dataset.carouselStep);
            button.disabled = maxScroll <= 1
                || (step < 0 && track.scrollLeft <= 1)
                || (step > 0 && track.scrollLeft >= maxScroll - 1);
        });
    };

    controls.forEach((button) => {
        button.addEventListener('click', () => {
            const card = track.querySelector('.trustee-card');
            const gap = Number.parseFloat(getComputedStyle(track).columnGap) || 0;
            const distance = card ? card.getBoundingClientRect().width + gap : track.clientWidth;

            track.scrollBy({
                left: Number(button.dataset.carouselStep) * distance,
                behavior: window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth',
            });
        });
    });

    track.addEventListener('scroll', updateControls, { passive: true });
    window.addEventListener('resize', updateControls);
    updateControls();
});

if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.documentElement.classList.add('has-reveal');

    const revealObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });

    document.querySelectorAll('[data-reveal]').forEach((element) => revealObserver.observe(element));
}
