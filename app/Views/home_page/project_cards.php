<?php $projectHeading = $featured ? 'h3' : 'h2'; ?>
<div class="project-grid">
    <?php foreach ($projects as $project) : ?>
        <article class="surface project-card">
            <div class="project-visual project-visual-<?= esc($project['tone'], 'attr') ?>">
                <?php if (isset($project['image']) && is_file(FCPATH . $project['image'])) : ?>
                    <img src="<?= esc(base_url($project['image']), 'attr') ?>"
                         alt="<?= esc('Screenshot of ' . $project['name'], 'attr') ?>" loading="lazy" decoding="async">
                <?php else : ?>
                    <span class="project-glyph" aria-hidden="true">
                        <i class="bi bi-<?= esc($project['icon'], 'attr') ?>"></i>
                    </span>
                <?php endif ?>
            </div>
            <div class="project-content">
                <div class="project-heading">
                    <<?= $projectHeading ?>><?= esc($project['name']) ?></<?= $projectHeading ?>>
                    <span class="status-pill <?= $project['status'] === 'In development' ? 'status-active' : '' ?>">
                        <?= esc($project['status']) ?>
                    </span>
                </div>
                <p><?= esc($project['summary']) ?></p>
                <?php if ($project['stack'] !== []) : ?>
                    <ul class="tag-list" aria-label="Technologies">
                        <?php foreach ($project['stack'] as $technology) : ?>
                            <li><?= esc($technology) ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>
            </div>
        </article>
    <?php endforeach ?>
</div>
