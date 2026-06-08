// Alpine theme store (single source of truth)
// Registered on `alpine:init` so it works whether Alpine is loaded via CDN or bundle.
document.addEventListener('alpine:init', () => {
    // If we're on admin pages, do not initialize theme store here — admin should stay light
    try {
        if (typeof window !== 'undefined' && window.location && window.location.pathname && window.location.pathname.startsWith('/admin')) {
            return;
        }
    } catch (e) {}
    if (!Alpine.store('theme')) {
        Alpine.store('theme', {
            darkMode: localStorage.getItem('darkMode') === 'true' || (localStorage.getItem('darkMode') === null && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches),

            toggle() {
                this.darkMode = !this.darkMode;
                try { localStorage.setItem('darkMode', this.darkMode); } catch (e) {}
                this.updateDocument();
            },

            updateDocument() {
                if (this.darkMode) document.documentElement.classList.add('dark');
                else document.documentElement.classList.remove('dark');
            },

            init() {
                this.updateDocument();
            }
        });

        // run init immediately
        const store = Alpine.store('theme');
        if (store && typeof store.init === 'function') store.init();
    }

    // Re-init lucide icons reactively when Alpine effects run
    Alpine.effect(() => {
        setTimeout(() => {
            if (typeof lucide !== 'undefined') lucide.createIcons();
        }, 50);
    });
});
