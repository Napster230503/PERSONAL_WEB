<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Projects<?= $this->endSection() ?>

<?= $this->section('script') ?>
<link rel="stylesheet" href="<?= esc(base_url('assets/css/projects.css'), 'attr') ?>">
<script defer src="<?= esc(base_url('assets/js/projects.js'), 'attr') ?>"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="projects-page" data-project-catalog data-github-feed="<?= esc(base_url('projects/github'), 'attr') ?>">
    <header class="page-heading project-page-heading">
        <div>
            <span class="feature-icon feature-blue"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
            <h1>Projects</h1>
            <p>Personal projects and selected work from my experience as a developer.</p>
        </div>
        <a class="btn btn-surface" href="<?= esc($profileUrl, 'attr') ?>" target="_blank" rel="noopener noreferrer">
            View GitHub Profile <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </header>

    <div class="surface catalog-filters" data-project-filters hidden>
        <div>
            <label class="form-label" for="project-search">Search Projects</label>
            <input class="form-control" id="project-search" type="search" placeholder="Search by title, keyword, or topic">
        </div>
        <div>
            <label class="form-label" for="project-technology">Technology</label>
            <select class="form-select" id="project-technology"><option value="">All technologies</option></select>
        </div>
        <div>
            <label class="form-label" for="project-category">Category</label>
            <select class="form-select" id="project-category"><option value="">All categories</option></select>
        </div>
    </div>

    <section class="catalog-section catalog-featured" aria-labelledby="featured-projects-title" data-project-section>
        <header class="section-heading">
            <h2 id="featured-projects-title">Featured Projects</h2>
        </header>
        <div data-project-featured>
            <?= view('home_page/catalog_cards', ['entries' => $featured, 'compact' => false], ['saveData' => false]) ?>
        </div>
        <p class="catalog-message surface" data-project-empty <?= $featured === [] ? '' : 'hidden' ?>>
            <?= $catalogUnavailable ? 'The project portfolio is temporarily unavailable.' : ($featured === [] ? 'No featured projects are published.' : 'No featured projects match your search.') ?>
        </p>
    </section>

    <?php if ($other !== []) : ?>
        <section class="catalog-section catalog-featured" aria-labelledby="additional-projects-title" data-project-section>
            <header class="section-heading">
                <h2 id="additional-projects-title">Other Projects</h2>
            </header>
            <?= view('home_page/catalog_cards', ['entries' => $other, 'compact' => false], ['saveData' => false]) ?>
            <p class="catalog-message surface" data-project-empty hidden>No projects match your search.</p>
        </section>
    <?php endif ?>

    <section class="catalog-section" aria-labelledby="github-projects-title" data-project-section>
        <header class="section-heading">
            <div>
                <h2 id="github-projects-title">Other GitHub Projects</h2>
                <p>Explore my personal repositories and other software development projects on GitHub.</p>
            </div>
        </header>
        <p class="catalog-message surface" role="status" data-project-loading hidden>
            <span class="spinner-border spinner-border-sm" aria-hidden="true"></span> Loading public repositories…
        </p>
        <p class="catalog-message surface" role="status" data-project-feed-status hidden></p>
        <div data-project-github></div>
        <p class="catalog-message surface" data-project-empty hidden>No repositories match your search.</p>
        <noscript><p class="catalog-message surface">Visit the GitHub profile to browse public repositories.</p></noscript>
    </section>
</div>
<?= $this->endSection() ?>
