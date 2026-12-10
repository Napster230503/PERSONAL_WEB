<?php
$homePage = url_is('/');
$navigation = [
    ['Overview', 'house-door', base_url(), $homePage, ''],
    ['About Me', 'person', base_url() . '#about', false, 'about'],
    ['Experience', 'briefcase', base_url('experience'), url_is('experience'), ''],
    ['Projects', 'folder2-open', base_url('projects'), url_is('projects'), ''],
    ['Skills', 'code-slash', base_url() . '#skills', false, 'skills'],
    ['Certificates', 'award', base_url() . '#certificates', false, 'certificates'],
    ['Contact', 'envelope', base_url('contact'), url_is('contact'), ''],
];
$isAdmin = session()->get('isLoggedIn') === true;
$adminNavigation = [
    ['Admin Experience', 'briefcase', 'admin/experience'],
    ['Admin Projects', 'folder2-open', 'admin/projects'],
];
$activeAdminPath = null;
if ($isAdmin) {
    foreach ($adminNavigation as [, , $path]) {
        if (url_is($path) || url_is($path . '/*')) {
            $activeAdminPath = $path;
            break;
        }
    }
}
?>
<aside class="app-sidebar portfolio-sidebar" id="portfolio-sidebar" aria-label="Portfolio navigation">
    <div class="sidebar-inner">
        <div class="sidebar-heading">
            <a class="sidebar-brand-link" href="<?= esc(base_url(), 'attr') ?>" aria-label="Fahmi Alamsyah, portfolio home">
                <span class="brand-mark" aria-hidden="true">FA</span>
                <span class="sidebar-label brand-name">
                    Fahmi Alamsyah <small>Personal Portfolio</small>
                </span>
            </a>
            <button type="button" class="icon-button sidebar-close" data-sidebar-dismiss aria-label="Close navigation">
                <i class="bi bi-x-lg" aria-hidden="true"></i>
            </button>
        </div>

        <nav class="sidebar-navigation" aria-label="Main navigation" <?= $homePage ? 'data-home-navigation' : '' ?>>
            <p class="sidebar-caption sidebar-label">Navigation</p>
            <ul class="sidebar-links">
                <?php foreach ($navigation as [$label, $icon, $url, $active, $fragment]) : ?>
                    <li>
                        <a class="sidebar-link" href="<?= esc($url, 'attr') ?>" title="<?= esc($label, 'attr') ?>"
                           <?= $active ? 'aria-current="page"' : '' ?>
                           <?= $homePage && $fragment !== '' ? 'data-home-section="' . esc($fragment, 'attr') . '"' : '' ?>
                           <?= $active && $homePage ? 'data-home-overview' : '' ?>>
                            <i class="bi bi-<?= esc($icon, 'attr') ?>" aria-hidden="true"></i>
                            <span class="sidebar-label"><?= esc($label) ?></span>
                        </a>
                    </li>
                <?php endforeach ?>
            </ul>

            <?php if ($isAdmin) : ?>
                <details class="sidebar-admin" <?= $activeAdminPath !== null ? 'open' : '' ?>>
                    <summary class="sidebar-link<?= $activeAdminPath !== null ? ' is-active' : '' ?>" title="Admin">
                        <i class="bi bi-shield-check" aria-hidden="true"></i>
                        <span class="sidebar-label">Admin</span>
                        <i class="bi bi-chevron-down sidebar-label sidebar-admin-chevron" aria-hidden="true"></i>
                    </summary>
                    <ul class="sidebar-links sidebar-admin-links">
                        <?php foreach ($adminNavigation as [$label, $icon, $path]) : ?>
                            <li>
                                <a class="sidebar-link" href="<?= esc(base_url($path), 'attr') ?>"
                                   <?= $activeAdminPath === $path ? 'aria-current="page"' : '' ?>>
                                    <i class="bi bi-<?= esc($icon, 'attr') ?>" aria-hidden="true"></i>
                                    <span class="sidebar-label"><?= esc($label) ?></span>
                                </a>
                            </li>
                        <?php endforeach ?>
                    </ul>
                </details>
            <?php endif ?>
        </nav>

        <div class="sidebar-bottom">
            <?php if ($isAdmin) : ?>
                <form action="<?= esc(base_url('logout'), 'attr') ?>" method="post">
                    <?= csrf_field() ?>
                    <button type="submit" class="sidebar-link" title="Sign out">
                        <i class="bi bi-box-arrow-right" aria-hidden="true"></i>
                        <span class="sidebar-label">Sign out</span>
                    </button>
                </form>
            <?php else : ?>
                <a class="sidebar-link" href="https://linkedin.com/in/fahmialamsyahn" target="_blank" rel="noopener noreferrer" title="LinkedIn">
                    <i class="bi bi-linkedin" aria-hidden="true"></i>
                    <span class="sidebar-label">LinkedIn</span>
                    <i class="bi bi-arrow-up-right sidebar-label sidebar-external" aria-hidden="true"></i>
                </a>
            <?php endif ?>
        </div>
    </div>
</aside>
