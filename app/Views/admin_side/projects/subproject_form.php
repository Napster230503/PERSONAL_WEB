<?php
$adding = $childId === null;
$suffix = $adding ? 'new' : $childId;
$action = $route . '/children/' . ($adding ? 'add' : rawurlencode($childId) . '/update');
?>
<details class="catalog-subproject project-child-form">
    <summary><?= esc($child['title'] ?? 'Add Subproject') ?> <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
    <form class="vstack gap-3" action="<?= esc(base_url($action), 'attr') ?>" method="post">
        <?= csrf_field() ?>
        <div>
            <label class="form-label" for="subproject-title-<?= esc($suffix, 'attr') ?>">Subproject name</label>
            <input type="text" class="form-control" id="subproject-title-<?= esc($suffix, 'attr') ?>" name="title" maxlength="130"
                   value="<?= esc($child['title'] ?? '', 'attr') ?>" required>
        </div>
        <div>
            <label class="form-label" for="subproject-summary-<?= esc($suffix, 'attr') ?>">Description</label>
            <textarea class="form-control" id="subproject-summary-<?= esc($suffix, 'attr') ?>" name="summary" rows="3" maxlength="1500"><?= esc($child['summary'] ?? '') ?></textarea>
        </div>
        <div><button class="btn btn-sm btn-primary" type="submit"><?= $adding ? 'Add Subproject' : 'Save Subproject' ?></button></div>
    </form>
    <?php if (! $adding) : ?>
        <details class="project-delete mt-3">
            <summary class="btn btn-sm btn-outline-danger">Remove subproject</summary>
            <form action="<?= esc(base_url($route . '/children/' . rawurlencode($childId) . '/delete'), 'attr') ?>" method="post" class="project-delete-panel surface">
                <?= csrf_field() ?>
                <p>Remove <?= esc($child['title']) ?> from this project?</p>
                <button type="submit" class="btn btn-sm btn-danger">Remove subproject</button>
            </form>
        </details>
    <?php endif ?>
</details>
