<?php $pageTitle = trim($this->renderSection('title')) ?: 'Overview'; ?>
<!doctype html>
<html lang="<?= url_is('admin/*') ? 'id' : 'en' ?>" data-bs-theme="light" data-theme-choice="system">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="description" content="Portfolio of Fahmi Alamsyah Nugroho, Software Engineer and Oracle ERP Specialist.">
    <title><?= esc($pageTitle) ?> | Fahmi Alamsyah</title>
    <link rel="icon" href="<?= esc(base_url('favicon.ico'), 'attr') ?>">
    <script src="<?= esc(base_url('assets/js/theme-init.js'), 'attr') ?>"></script>
    <link rel="stylesheet" href="<?= esc(base_url('dist/css/adminlte.min.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/icons.css'), 'attr') ?>">
    <link rel="stylesheet" href="<?= esc(base_url('assets/css/portfolio.css'), 'attr') ?>">
    <script defer src="<?= esc(base_url('assets/js/portfolio.js'), 'attr') ?>"></script>
    <?= $this->renderSection('script') ?>
</head>
<body class="portfolio-body">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <div class="app-wrapper portfolio-shell">
        <?= view('layout/header', ['pageTitle' => $pageTitle]) ?>
        <?= view('layout/sidebar') ?>
        <div class="sidebar-backdrop" data-sidebar-dismiss aria-hidden="true" hidden></div>
        <main class="app-main" id="main-content" tabindex="-1">
            <div class="page-container">
                <?= $this->renderSection('content') ?>
            </div>
        </main>
        <?= view('layout/footer') ?>
    </div>
</body>
</html>
