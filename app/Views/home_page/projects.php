<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Projects<?= $this->endSection() ?>
<?= $this->section('content') ?>

<header class="page-heading">
    <span class="feature-icon feature-blue"><i class="bi bi-folder2-open" aria-hidden="true"></i></span>
    <h1>Projects</h1>
    <p>Personal projects and selected work from my experience as a developer.</p>
</header>

<?= view('home_page/project_cards', ['projects' => $projects, 'featured' => false]) ?>

<?= $this->endSection() ?>
