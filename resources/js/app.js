import './bootstrap';
import { createApp } from 'vue';
import { createElement } from 'react';
import { createRoot } from 'react-dom/client';
import Shop from './components/Shop.vue';
import Cart from './components/Cart.jsx';

// Vue: the collection, the theme switch and the "add" actions.
const shopEl = document.getElementById('shop-app');
if (shopEl) {
    createApp(Shop, {
        products: JSON.parse(shopEl.dataset.products || '[]'),
    }).mount(shopEl);
}

// React: the cart button and the drawer.
const cartEl = document.getElementById('cart-root');
if (cartEl) {
    createRoot(cartEl).render(createElement(Cart));
}

// Day / night switch. The choice is saved in localStorage.
const modeToggle = document.getElementById('mode-toggle');

if (modeToggle) {
    const root = document.documentElement;

    const syncModeButton = () => {
        modeToggle.setAttribute('aria-pressed', root.dataset.mode === 'dark' ? 'true' : 'false');
    };

    syncModeButton();

    modeToggle.addEventListener('click', () => {
        const dark = root.dataset.mode === 'dark';

        if (dark) {
            delete root.dataset.mode;
        } else {
            root.dataset.mode = 'dark';
        }

        try {
            localStorage.setItem('elysee-mode', dark ? 'light' : 'dark');
        } catch (error) {
            // Storage is blocked: the switch still works for this visit.
        }

        syncModeButton();
    });
}

// Reveal blocks as they enter the viewport.
const items = document.querySelectorAll('[data-reveal]');

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    // Use a data attribute, not a class. Vue and React re-render
                    // their own class list and would drop a class we add here.
                    entry.target.dataset.visible = 'true';
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.15 },
    );

    items.forEach((el) => observer.observe(el));
} else {
    items.forEach((el) => {
        el.dataset.visible = 'true';
    });
}
