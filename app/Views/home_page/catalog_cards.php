<div class="catalog-grid">
    <?php foreach ($entries as $project) : ?>
        <?php
        $repository = $project['repository'];
        $hasImage = $project['thumbnail'] !== '' || $project['image'] !== '';
        $hasDetails = $project['company'] !== '' || $project['role'] !== '' || $project['detail'] !== ''
            || $project['children'] !== [] || ($repository['topics'] ?? []) !== [];
        $tech = array_values(array_unique(array_filter([...$project['technology'], $repository['language'] ?? ''])));
        ?>
        <article class="surface project-card catalog-card" data-project-card
                 data-category="<?= esc($project['category'], 'attr') ?>"
                 data-technology="<?= esc(json_encode($tech, JSON_INVALID_UTF8_SUBSTITUTE), 'attr') ?>">
            <?php if (! $compact || $hasImage) : ?>
                <div class="project-visual project-visual-<?= esc($project['tone'], 'attr') ?><?= $compact ? ' catalog-visual-compact' : '' ?>">
                    <?php if ($hasImage) : ?>
                        <?php $path = $project['thumbnail'] !== '' ? 'projects/thumbnail/' . $project['thumbnailId'] : $project['image']; ?>
                        <img src="<?= esc(base_url($path), 'attr') ?>" alt="<?= esc('Preview of ' . $project['title'], 'attr') ?>" loading="lazy" decoding="async">
                    <?php else : ?>
                        <span class="project-glyph" aria-hidden="true">
                            <i class="bi bi-<?= esc($project['icon'], 'attr') ?>"></i>
                        </span>
                    <?php endif ?>
                </div>
            <?php endif ?>

            <div class="project-content catalog-card-content">
                <div class="catalog-card-tags">
                    <span class="catalog-category"><?= esc($project['category']) ?></span>
                    <?php if ($project['status'] !== '') : ?>
                        <span class="status-pill <?= strcasecmp($project['status'], 'In Development') === 0 ? 'status-active' : '' ?>"><?= esc($project['status']) ?></span>
                    <?php endif ?>
                    <?php if ($repository !== null) : ?>
                        <?php if ($repository['fork']) : ?>
                            <span class="status-pill">Fork</span>
                        <?php endif ?>
                        <?php if ($repository['state'] !== '') : ?>
                            <span class="status-pill"><?= esc($repository['state']) ?></span>
                        <?php endif ?>
                    <?php endif ?>
                </div>

                <div class="project-heading catalog-card-heading">
                    <h3><?= esc($project['title']) ?></h3>
                </div>
                <?php if ($project['subtitle'] !== '') : ?>
                    <p class="catalog-subtitle"><?= esc($project['subtitle']) ?></p>
                <?php endif ?>
                <?php if ($project['summary'] !== '') : ?>
                    <p class="catalog-summary"><?= nl2br(esc($project['summary']), false) ?></p>
                <?php endif ?>
                <?php if ($tech !== []) : ?>
                    <ul class="tag-list" aria-label="Technologies">
                        <?php foreach ($tech as $technology) : ?>
                            <li><?= esc($technology) ?></li>
                        <?php endforeach ?>
                    </ul>
                <?php endif ?>

                <?php if ($hasDetails) : ?>
                    <details class="catalog-details">
                        <summary>View details <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                        <?php if ($project['company'] !== '' || $project['role'] !== '') : ?>
                            <dl class="catalog-project-facts">
                                <?php if ($project['company'] !== '') : ?>
                                    <dt>Company</dt><dd><?= esc($project['company']) ?></dd>
                                <?php endif ?>
                                <?php if ($project['role'] !== '') : ?>
                                    <dt>Role</dt><dd><?= esc($project['role']) ?></dd>
                                <?php endif ?>
                            </dl>
                        <?php endif ?>
                        <?php if ($project['detail'] !== '') : ?>
                            <p><?= nl2br(esc($project['detail']), false) ?></p>
                        <?php endif ?>
                        <?php if ($project['children'] !== []) : ?>
                            <div class="catalog-subprojects">
                                <?php foreach ($project['children'] as $child) : ?>
                                    <details class="catalog-subproject">
                                        <summary><?= esc($child['title']) ?> <i class="bi bi-chevron-down" aria-hidden="true"></i></summary>
                                        <?php if ($child['summary'] !== '') : ?>
                                            <p><?= nl2br(esc($child['summary']), false) ?></p>
                                        <?php endif ?>
                                    </details>
                                <?php endforeach ?>
                            </div>
                        <?php endif ?>
                        <?php if (($repository['topics'] ?? []) !== []) : ?>
                            <ul class="tag-list" aria-label="GitHub topics">
                                <?php foreach ($repository['topics'] as $topic) : ?>
                                    <li><?= esc($topic) ?></li>
                                <?php endforeach ?>
                            </ul>
                        <?php endif ?>
                    </details>
                <?php endif ?>

                <?php if ($repository !== null) : ?>
                    <div class="catalog-repository-footer">
                        <?php if ($repository['updated'] !== '') : ?>
                            <small>Updated <time datetime="<?= esc($repository['updated'], 'attr') ?>"><?= esc(date('M j, Y', strtotime($repository['updated']))) ?></time></small>
                        <?php endif ?>
                        <a class="text-link" href="<?= esc($repository['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer">
                            View repository <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
                        </a>
                    </div>
                <?php endif ?>
            </div>
        </article>
    <?php endforeach ?>
</div>
