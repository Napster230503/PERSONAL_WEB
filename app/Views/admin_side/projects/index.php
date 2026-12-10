<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Admin Projects<?= $this->endSection() ?>

<?= $this->section('script') ?>
<link rel="stylesheet" href="<?= esc(base_url('assets/css/projects.css'), 'attr') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="project-admin-page" lang="en">
    <header class="page-heading project-page-heading">
        <div>
            <span class="feature-icon feature-blue"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
            <h1>Admin Projects</h1>
            <p>Manage portfolio content, publication, and GitHub projects.</p>
        </div>
        <?php if (! $catalogUnavailable) : ?>
            <div class="project-action-group">
                <a class="btn btn-primary" href="<?= esc(base_url('admin/projects/new'), 'attr') ?>">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Add Project
                </a>
                <form action="<?= esc(base_url('admin/projects/sync'), 'attr') ?>" method="post" data-submit-feedback="Syncing…">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-surface">
                        <span data-submit-label>Sync GitHub</span>
                        <span class="spinner-border spinner-border-sm" data-submit-spinner aria-hidden="true" hidden></span>
                    </button>
                </form>
            </div>
        <?php endif ?>
    </header>

    <?= view('layout/notifications') ?>

    <?php if ($catalogUnavailable) : ?>
        <p class="catalog-message surface">The project catalog is temporarily unavailable.</p>
    <?php else : ?>
        <?php if ($githubStatus === 'stale') : ?>
            <p class="catalog-message surface">Showing the last available GitHub repository list.</p>
        <?php elseif ($githubStatus === 'unavailable') : ?>
            <p class="catalog-message surface">GitHub repositories are temporarily unavailable. Portfolio projects are still editable.</p>
        <?php endif ?>

        <?php if ($projects === []) : ?>
            <p class="catalog-message surface">No projects yet. Add a project to start building the portfolio.</p>
        <?php else : ?>
            <section class="surface project-admin-list" aria-labelledby="project-admin-list-title">
                <header class="admin-card-header">
                    <h2 id="project-admin-list-title">Portfolio Projects</h2>
                </header>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($projects as $project) : ?>
                        <?php $route = 'admin/projects/' . rawurlencode($project['id']); ?>
                        <li class="project-admin-row">
                            <div class="project-admin-row-title">
                                <h3><?= esc($project['title']) ?></h3>
                                <div class="catalog-card-tags">
                                    <span><?= esc($project['category']) ?></span>
                                    <?php if ($project['repository'] !== null) : ?><span>GitHub</span><?php endif ?>
                                    <?php if ($project['featured']) : ?><span class="status-pill">Featured</span><?php endif ?>
                                    <span class="status-pill <?= $project['published'] ? 'status-active' : '' ?>"><?= $project['published'] ? 'Published' : 'Unpublished' ?></span>
                                </div>
                            </div>
                            <div class="project-action-group">
                                <a class="btn btn-sm btn-outline-primary" href="<?= esc(base_url($route . '/edit'), 'attr') ?>"
                                   aria-label="<?= esc('Edit ' . $project['title'], 'attr') ?>">Edit</a>
                                <form action="<?= esc(base_url($route . '/publish'), 'attr') ?>" method="post">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="published" value="<?= $project['published'] ? '0' : '1' ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-secondary"
                                            aria-label="<?= esc(($project['published'] ? 'Unpublish ' : 'Publish ') . $project['title'], 'attr') ?>">
                                        <?= $project['published'] ? 'Unpublish' : 'Publish' ?>
                                    </button>
                                </form>
                                <details class="project-delete">
                                    <summary class="btn btn-sm btn-outline-danger"
                                             aria-label="<?= esc('Remove ' . $project['title'], 'attr') ?>">Remove</summary>
                                    <form action="<?= esc(base_url($route . '/delete'), 'attr') ?>" method="post" class="project-delete-panel surface">
                                        <?= csrf_field() ?>
                                        <p>Remove <?= esc($project['title']) ?> from the portfolio?</p>
                                        <button type="submit" class="btn btn-sm btn-danger">Remove from portfolio</button>
                                    </form>
                                </details>
                            </div>
                        </li>
                    <?php endforeach ?>
                </ul>
            </section>
        <?php endif ?>
    <?php endif ?>
</div>
<?= $this->endSection() ?>
