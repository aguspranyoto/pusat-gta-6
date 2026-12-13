import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Start Alpine on DOMContentLoaded so page-specific ES modules pushed via @stack('head')
// (such as leonida-map.js) finish registering their x-data factories before Alpine walks the DOM.
const startAlpine = () => {
    if (!window.__pusatgta6AlpineStarted) {
        window.__pusatgta6AlpineStarted = true;
        Alpine.start();
    }
};

if (document.readyState === 'complete') {
    startAlpine();
} else {
    document.addEventListener('DOMContentLoaded', startAlpine, { once: true });
}
