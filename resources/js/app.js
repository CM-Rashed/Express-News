import { animate, scroll } from 'motion';

const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const logo = document.querySelector('.masthead-logo');
if (logo && !reduced) {
    animate(logo, { opacity: [0, 1], y: [-12, 0] }, { duration: 0.5, ease: [0.22, 1, 0.36, 1] });
}

const progressBar = document.getElementById('scroll-progress');
if (progressBar && !reduced) {
    scroll(animate(progressBar, { scaleX: [0, 1] }));
}

const searchPanel = document.getElementById('search-panel');
const toggleSearch = () => {
    if (!searchPanel) return;
    const isHidden = searchPanel.classList.contains('hidden');
    searchPanel.classList.toggle('hidden', !isHidden);
    if (isHidden) {
        if (!reduced) animate(searchPanel, { opacity: [0, 1], y: [-6, 0] }, { duration: 0.2 });
        searchPanel.querySelector('input')?.focus();
    }
};
document.getElementById('search-toggle-btn')?.addEventListener('click', toggleSearch);
document.getElementById('mobile-search-btn')?.addEventListener('click', toggleSearch);

const openBtn = document.getElementById('menu-open-btn');
const closeBtn = document.getElementById('menu-close-btn');
const overlay = document.getElementById('mobile-drawer-overlay');
const drawer = document.getElementById('mobile-drawer');

openBtn?.addEventListener('click', () => {
    overlay?.classList.remove('hidden');
    if (drawer && !reduced) animate(drawer, { x: [-300, 0] }, { duration: 0.28, ease: [0.22, 1, 0.36, 1] });
});

const closeDrawer = () => overlay?.classList.add('hidden');
closeBtn?.addEventListener('click', closeDrawer);
overlay?.addEventListener('click', (e) => {
    if (e.target === overlay) closeDrawer();
});

const topBtn = document.getElementById('scroll-top-btn');
const navbar = document.getElementById('main-navbar');
window.addEventListener('scroll', () => {
    const scrolled = window.scrollY > 280;
    topBtn?.classList.toggle('hidden', !scrolled);
    topBtn?.classList.toggle('flex', scrolled);
    navbar?.classList.toggle('shadow-md', window.scrollY > 40);
}, { passive: true });

topBtn?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));