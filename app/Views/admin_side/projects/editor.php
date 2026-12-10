<?php
$editing = $project !== null;
$repository = $project['repository'] ?? null;
$heading = $editing ? 'Edit Project' : 'Add Project';
$route = $editing ? 'admin/projects/' . rawurlencode($project['id']) : 'admin/projects';
$value = static function (string $key, string $default): string {
    $saved = old($key, null, false);
    return is_string($saved) ? $saved : $default;
};
$featured = old('title', null, false) !== null ? old('featured', '', false) === '1' : ($project['featured'] ?? false);
?>
<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?><?= esc($heading) ?><?= $this->endSection() ?>

<?= $this->section('script') ?>
<link rel="stylesheet" href="<?= esc(base_url('assets/css/projects.css'), 'attr') ?>">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="project-admin-page" lang="en">
    <header class="page-heading">
        <a class="text-link mb-3" href="<?= esc(base_url('admin/projects'), 'attr') ?>"><i class="bi bi-arrow-left" aria-hidden="true"></i> All projects</a>
        <h1><?= esc($heading) ?></h1>
        <?php if ($editing) : ?><p><?= esc($project['title']) ?></p><?php endif ?>
    </header>

    <?= view('layout/notifications') ?>

    <div class="project-editor-grid">
        <section class="surface form-panel" aria-labelledby="project-fields-title">
            <h2 id="project-fields-title">Project details</h2>
            <form action="<?= esc(base_url($route . ($editing ? '/update' : '/save')), 'attr') ?>" method="post" enctype="multipart/form-data" class="vstack gap-3">
                <?= csrf_field() ?>
                <div>
                    <label for="project-title" class="form-label">Project name</label>
                    <input type="text" class="form-control" id="project-title" name="title" maxlength="130"
                           value="<?= esc($value('title', $project['title'] ?? ''), 'attr') ?>" <?= $repository !== null ? 'readonly' : 'required' ?>>
                </div>
                <div>
                    <label for="project-subtitle" class="form-label">Subtitle</label>
                    <input type="text" class="form-control" id="project-subtitle" name="subtitle" maxlength="160" value="<?= esc($value('subtitle', $project['subtitle'] ?? ''), 'attr') ?>">
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label for="project-category" class="form-label">Project Category</label>
                        <select class="form-select" name="category" id="project-category" required>
                            <?php foreach ($categories as $category) : ?>
                                <option value="<?= esc($category, 'attr') ?>" <?= $value('category', $project['category'] ?? 'Personal Project') === $category ? 'selected' : '' ?>><?= esc($category) ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="col-sm-6">
                        <label for="project-status" class="form-label">Project Status</label>
                        <input type="text" class="form-control" id="project-status" name="status" maxlength="60" value="<?= esc($value('status', $project['status'] ?? ''), 'attr') ?>">
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <label for="project-company" class="form-label">Company</label>
                        <input type="text" class="form-control" id="project-company" name="company" maxlength="130" value="<?= esc($value('company', $project['company'] ?? ''), 'attr') ?>">
                    </div>
                    <div class="col-sm-6">
                        <label for="project-role" class="form-label">Role</label>
                        <input type="text" class="form-control" id="project-role" name="role" maxlength="100" value="<?= esc($value('role', $project['role'] ?? ''), 'attr') ?>">
                    </div>
                </div>
                <div>
                    <label for="project-summary" class="form-label"><?= $repository === null ? 'Description' : 'Custom description' ?></label>
                    <textarea class="form-control" id="project-summary" name="summary" rows="3" maxlength="1500"
                              placeholder="<?= esc($repository['description'] ?? '', 'attr') ?>"><?= esc($value('summary', $project['customSummary'] ?? $project['summary'] ?? '')) ?></textarea>
                    <?php if ($repository !== null) : ?><p class="form-text mb-0">Leave blank to use the GitHub description.</p><?php endif ?>
                </div>
                <div>
                    <label for="project-detail" class="form-label">Additional details</label>
                    <textarea class="form-control" id="project-detail" name="detail" rows="3" maxlength="2500"><?= esc($value('detail', $project['detail'] ?? '')) ?></textarea>
                </div>
                <div>
                    <label for="project-technology" class="form-label">Technologies</label>
                    <input type="text" class="form-control" id="project-technology" name="technology" maxlength="400"
                           aria-describedby="technology-help" value="<?= esc($value('technology', implode(', ', $project['customTechnology'] ?? $project['technology'] ?? [])), 'attr') ?>">
                    <p class="form-text mb-0" id="technology-help">Separate technology names with commas.</p>
                </div>
                <div class="row g-3 align-items-end">
                    <div class="col-sm-6">
                        <label for="project-order" class="form-label">Display Order</label>
                        <input type="number" min="0" max="99999" class="form-control" id="project-order" name="order"
                               value="<?= esc($value('order', (string) ($project['order'] ?? 1000)), 'attr') ?>" required>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="checkbox" id="project-featured" name="featured" value="1" <?= $featured ? 'checked' : '' ?>>
                            <label class="form-check-label" for="project-featured">Featured Project</label>
                        </div>
                    </div>
                </div>
                <div>
                    <label for="project-thumbnail" class="form-label">Upload Thumbnail</label>
                    <?php if (($project['thumbnail'] ?? '') !== '') : ?>
                        <img class="project-editor-thumbnail" src="<?= esc(base_url('admin/projects/thumbnail/' . $project['thumbnailId']), 'attr') ?>"
                             alt="<?= esc('Current thumbnail for ' . $project['title'], 'attr') ?>">
                    <?php elseif (($project['image'] ?? '') !== '') : ?>
                        <img class="project-editor-thumbnail" src="<?= esc(base_url($project['image']), 'attr') ?>"
                             alt="<?= esc('Current thumbnail for ' . $project['title'], 'attr') ?>">
                    <?php endif ?>
                    <input type="file" class="form-control" id="project-thumbnail" name="thumbnail" accept="image/jpeg,image/png,image/webp"
                           aria-describedby="thumbnail-help">
                    <p class="form-text mb-0" id="thumbnail-help">JPEG, PNG, or WebP. Up to 2 MB and 3000 pixels per side.</p>
                </div>
                <div class="project-action-group">
                    <button type="submit" class="btn btn-primary"><?= $editing ? 'Save Project' : 'Add Draft Project' ?></button>
                    <a href="<?= esc(base_url('admin/projects'), 'attr') ?>" class="btn btn-surface">Cancel</a>
                </div>
            </form>
        </section>

        <?php if ($editing) : ?>
            <section class="surface form-panel" aria-labelledby="project-children-title">
                <h2 id="project-children-title">Subprojects</h2>
                <?php if ($project['children'] !== []) : ?>
                    <div class="catalog-subprojects mb-3">
                        <?php foreach ($project['children'] as $childId => $child) : ?>
                            <?= view('admin_side/projects/subproject_form', [
                                'route' => $route, 'childId' => $childId, 'child' => $child,
                            ], ['saveData' => false]) ?>
                        <?php endforeach ?>
                    </div>
                <?php endif ?>
                <?= view('admin_side/projects/subproject_form', [
                    'route' => $route, 'childId' => null, 'child' => null,
                ], ['saveData' => false]) ?>
            </section>
        <?php endif ?>
    </div>
</div>
<?= $this->endSection() ?>
