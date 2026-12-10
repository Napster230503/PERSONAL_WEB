(() => {
    const root = document.documentElement;
    const system = window.matchMedia('(prefers-color-scheme: dark)');
    let choice = 'system';

    try {
        const saved = localStorage.getItem('portfolio-theme');
        if (['light', 'dark', 'system'].includes(saved)) {
            choice = saved;
        }
        if (localStorage.getItem('sidebar-state') === 'collapsed') {
            root.dataset.sidebarCollapsed = 'true';
        }
    } catch {
        // The system preference still applies when storage is unavailable.
    }

    const apply = () => {
        root.dataset.themeChoice = choice;
        root.dataset.bsTheme = choice === 'system'
            ? (system.matches ? 'dark' : 'light')
            : choice;
    };

    apply();
    system.addEventListener('change', apply);
    document.addEventListener('portfolio:theme', (event) => {
        choice = event.detail;
        apply();
        try {
            localStorage.setItem('portfolio-theme', choice);
        } catch {
            // The selected theme remains active for this page.
        }
    });
})();
