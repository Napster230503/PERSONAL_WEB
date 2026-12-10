<header class="app-header portfolio-topbar">
    <div class="topbar-inner">
        <button type="button" class="icon-button sidebar-toggle" data-sidebar-toggle
                aria-label="Toggle navigation" aria-controls="portfolio-sidebar" aria-expanded="true"
                title="Toggle navigation">
            <i class="bi bi-layout-sidebar-inset" aria-hidden="true"></i>
        </button>
        <div class="topbar-divider" aria-hidden="true"></div>
        <div class="topbar-location">
            <a class="topbar-home" href="<?= esc(base_url(), 'attr') ?>">Portfolio</a>
            <i class="bi bi-chevron-right" aria-hidden="true"></i>
            <span><?= esc($pageTitle) ?></span>
        </div>
        <details class="theme-switcher">
            <summary class="theme-trigger icon-button" aria-label="Color theme" title="Color theme">
                <i class="bi bi-sun theme-sun" aria-hidden="true"></i>
                <i class="bi bi-moon-stars theme-moon" aria-hidden="true"></i>
                <i class="bi bi-chevron-down theme-chevron" aria-hidden="true"></i>
            </summary>
            <div class="theme-options">
                <button type="button" data-theme-option="light" aria-pressed="false">
                    <i class="bi bi-sun" aria-hidden="true"></i> Light
                    <i class="bi bi-check-lg theme-check" aria-hidden="true"></i>
                </button>
                <button type="button" data-theme-option="dark" aria-pressed="false">
                    <i class="bi bi-moon-stars" aria-hidden="true"></i> Dark
                    <i class="bi bi-check-lg theme-check" aria-hidden="true"></i>
                </button>
                <button type="button" data-theme-option="system" aria-pressed="true">
                    <i class="bi bi-display" aria-hidden="true"></i> System Default
                    <i class="bi bi-check-lg theme-check" aria-hidden="true"></i>
                </button>
            </div>
        </details>
    </div>
</header>
