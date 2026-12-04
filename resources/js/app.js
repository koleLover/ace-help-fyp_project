import icons from './icons.json';
import './chatbot';

// Mobile menu for the role dashboard (open and close the sidebar).
const menuButton = document.querySelector('[data-mobile-menu]');
const sidebar = document.querySelector('.sidebar');

if (menuButton && sidebar) {
    const icon = (name) =>
        `<svg aria-hidden="true" class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">${icons[name]}</svg>`;
    let backdrop = null;

    const setOpen = (open) => {
        sidebar.classList.toggle('sidebar--open', open);
        menuButton.innerHTML = icon(open ? 'x' : 'menu');
        menuButton.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');

        if (open && !backdrop) {
            backdrop = document.createElement('button');
            backdrop.className = 'sidebar-backdrop';
            backdrop.type = 'button';
            backdrop.setAttribute('aria-label', 'Close menu');
            backdrop.addEventListener('click', () => setOpen(false));
            sidebar.after(backdrop);
        }

        if (!open && backdrop) {
            backdrop.remove();
            backdrop = null;
        }
    };

    menuButton.addEventListener('click', () => setOpen(!sidebar.classList.contains('sidebar--open')));
}

// Hero illustration: tilts and shifts layers with the mouse for a 3D feel.
const heroVisual = document.querySelector('.hero__visual--art');
const heroArt = heroVisual && heroVisual.querySelector('.hero-art');

if (heroArt && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const layers = heroArt.querySelectorAll('.ha-par');
    const move = (e) => {
        const r = heroVisual.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width - 0.5) * 2;
        const y = ((e.clientY - r.top) / r.height - 0.5) * 2;
        heroArt.style.setProperty('--ry', `${(x * 9).toFixed(2)}deg`);
        heroArt.style.setProperty('--rx', `${(-y * 7).toFixed(2)}deg`);
        layers.forEach((l) => {
            const d = Number(l.dataset.depth || 0);
            l.style.transform = `translate(${(x * d).toFixed(1)}px, ${(y * d).toFixed(1)}px)`;
        });
    };
    const reset = () => {
        heroArt.style.setProperty('--ry', '0deg');
        heroArt.style.setProperty('--rx', '0deg');
        layers.forEach((l) => (l.style.transform = ''));
    };
    heroVisual.addEventListener('mousemove', move);
    heroVisual.addEventListener('mouseleave', reset);
}

// Videos page: same mouse-follow 3D effect for the player illustration.
const vdBox = document.querySelector('.vd-hero__art');
const vdArt = vdBox && vdBox.querySelector('.video-art');

if (vdArt && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const layers = vdArt.querySelectorAll('.ha-par');
    vdBox.addEventListener('mousemove', (e) => {
        const r = vdBox.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width - 0.5) * 2;
        const y = ((e.clientY - r.top) / r.height - 0.5) * 2;
        vdArt.style.setProperty('--ry', `${(x * 9).toFixed(2)}deg`);
        vdArt.style.setProperty('--rx', `${(-y * 7).toFixed(2)}deg`);
        layers.forEach((l) => {
            const d = Number(l.dataset.depth || 0);
            l.style.transform = `translate(${(x * d).toFixed(1)}px, ${(y * d).toFixed(1)}px)`;
        });
    });
    vdBox.addEventListener('mouseleave', () => {
        vdArt.style.setProperty('--ry', '0deg');
        vdArt.style.setProperty('--rx', '0deg');
        layers.forEach((l) => (l.style.transform = ''));
    });
}

// Top bar: hide while scrolling down, show again (with its own colour) when scrolling up.
const topbar = document.querySelector('.topbar');

if (topbar) {
    let lastY = window.scrollY;
    const update = () => {
        const y = window.scrollY;
        topbar.classList.toggle('topbar--stuck', y > 120);
        if (Math.abs(y - lastY) > 6) {
            topbar.classList.toggle('topbar--hidden', y > lastY && y > 240);
            lastY = y;
        }
        if (y <= 120) topbar.classList.remove('topbar--hidden');
    };
    window.addEventListener('scroll', update, { passive: true });
    update();
}

// Modules dropdown: also opens on tap (touch screens).
document.querySelectorAll('[data-nav-drop]').forEach((drop) => {
    const btn = drop.querySelector('.nav-drop__btn');
    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const open = drop.classList.toggle('nav-drop--open');
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    document.addEventListener('click', () => {
        drop.classList.remove('nav-drop--open');
        btn.setAttribute('aria-expanded', 'false');
    });
});

// Role page: the person illustration tilts to follow the mouse.
const roleVisual = document.querySelector('.role-hero__visual');
const roleArt = roleVisual && roleVisual.querySelector('.person-illustration');

if (roleArt && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    roleVisual.addEventListener('mousemove', (e) => {
        const r = roleVisual.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width - 0.5) * 2;
        const y = ((e.clientY - r.top) / r.height - 0.5) * 2;
        roleArt.style.setProperty('--ry', `${(x * 10).toFixed(2)}deg`);
        roleArt.style.setProperty('--rx', `${(-y * 7).toFixed(2)}deg`);
    });
    roleVisual.addEventListener('mouseleave', () => {
        roleArt.style.setProperty('--ry', '0deg');
        roleArt.style.setProperty('--rx', '0deg');
    });
}

// General Info hero: same mouse-follow 3D effect for the knowledgebook illustration.
const giBox = document.querySelector('.gi-hero2__art');
const giArt = giBox && giBox.querySelector('.gi-hero-art');

if (giArt && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const layers = giArt.querySelectorAll('.ha-par');
    const hero = document.querySelector('.gi-hero2');
    hero.addEventListener('mousemove', (e) => {
        const r = hero.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width - 0.5) * 2;
        const y = ((e.clientY - r.top) / r.height - 0.5) * 2;
        giArt.style.setProperty('--ry', `${(x * 8).toFixed(2)}deg`);
        giArt.style.setProperty('--rx', `${(-y * 6).toFixed(2)}deg`);
        layers.forEach((l) => {
            const d = Number(l.dataset.depth || 0);
            l.style.transform = `translate(${(x * d).toFixed(1)}px, ${(y * d).toFixed(1)}px)`;
        });
    });
    hero.addEventListener('mouseleave', () => {
        giArt.style.setProperty('--ry', '0deg');
        giArt.style.setProperty('--rx', '0deg');
        layers.forEach((l) => (l.style.transform = ''));
    });
}

// Home features hero: the illustration follows the mouse a little, like the other heroes.
const ftBox = document.querySelector('.ft-hero__art');
const ftArt = ftBox && ftBox.querySelector('.ft-hero-art');

if (ftArt && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const layers = ftArt.querySelectorAll('.ha-par');
    const ftHero = document.querySelector('.ft-hero');
    ftHero.addEventListener('mousemove', (e) => {
        const r = ftHero.getBoundingClientRect();
        const x = ((e.clientX - r.left) / r.width - 0.5) * 2;
        const y = ((e.clientY - r.top) / r.height - 0.5) * 2;
        ftArt.style.setProperty('--ry', `${(x * 8).toFixed(2)}deg`);
        ftArt.style.setProperty('--rx', `${(-y * 6).toFixed(2)}deg`);
        layers.forEach((l) => {
            const d = Number(l.dataset.depth || 0);
            l.style.transform = `translate(${(x * d).toFixed(1)}px, ${(y * d).toFixed(1)}px)`;
        });
    });
    ftHero.addEventListener('mouseleave', () => {
        ftArt.style.setProperty('--ry', '0deg');
        ftArt.style.setProperty('--rx', '0deg');
        layers.forEach((l) => (l.style.transform = ''));
    });
}

// Mobile navbar menu toggle.
document.querySelectorAll('[data-nav-toggle]').forEach((btn) => {
    const bar = btn.closest('.topbar');
    btn.addEventListener('click', () => {
        const open = bar.classList.toggle('topbar--menu');
        btn.setAttribute('aria-expanded', String(open));
    });
});
