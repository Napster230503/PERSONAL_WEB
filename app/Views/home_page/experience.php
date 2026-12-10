<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Experience<?= $this->endSection() ?>
<?= $this->section('content') ?>

<header class="page-heading">
    <span class="feature-icon feature-blue"><i class="bi bi-briefcase" aria-hidden="true"></i></span>
    <h1>Work Experience</h1>
    <p>My roles and responsibilities across enterprise systems and web development.</p>
</header>

<?php if ($groups === null || $groups === []) : ?>
    <?= view('home_page/timeline', ['experiences' => $groups, 'preview' => false]) ?>
<?php else : ?>
    <ol class="experience-timeline company-timeline">
        <?php foreach ($groups as $company) : ?>
            <?php $hasMultiplePositions = count($company['positions']) > 1; ?>
            <li class="timeline-item">
                <article class="surface timeline-card company-card">
                    <header class="timeline-heading company-heading">
                        <div>
                            <h2><?= esc($company['company']) ?></h2>
                            <?php if (! $hasMultiplePositions && $company['positions'][0]['title'] !== '') : ?>
                                <p class="timeline-role"><?= esc($company['positions'][0]['title']) ?></p>
                            <?php endif ?>
                        </div>
                        <?php if ($company['period'] !== '' || $company['duration'] !== '') : ?>
                            <div class="company-period">
                                <?php if ($company['period'] !== '') : ?>
                                    <span class="timeline-period"><?= esc($company['period']) ?></span>
                                <?php endif ?>
                                <?php if ($company['duration'] !== '') : ?>
                                    <span class="company-duration"><?= esc($company['duration']) ?> total</span>
                                <?php endif ?>
                            </div>
                        <?php endif ?>
                    </header>
                    <?php if ($hasMultiplePositions) : ?>
                        <ol class="position-timeline" aria-label="Positions at <?= esc($company['company'], 'attr') ?>">
                            <?php foreach ($company['positions'] as $position) : ?>
                                <li class="position-item">
                                    <?php if ($position['title'] !== '') : ?>
                                        <h3><?= esc($position['title']) ?></h3>
                                    <?php endif ?>
                                    <div class="position-meta">
                                        <?php if ($position['period'] !== '') : ?>
                                            <span><?= esc($position['period']) ?></span>
                                        <?php endif ?>
                                        <?php if ($position['current']) : ?>
                                            <span class="status-pill status-active">Current Position</span>
                                        <?php endif ?>
                                    </div>
                                    <?php if ($position['description'] !== '') : ?>
                                        <p class="timeline-description"><?= nl2br(esc($position['description']), false) ?></p>
                                    <?php endif ?>
                                </li>
                            <?php endforeach ?>
                        </ol>
                    <?php else : ?>
                        <?php $position = $company['positions'][0]; ?>
                        <?php if ($position['current']) : ?>
                            <div class="position-meta"><span class="status-pill status-active">Current Position</span></div>
                        <?php endif ?>
                        <?php if ($position['description'] !== '') : ?>
                            <p class="timeline-description"><?= nl2br(esc($position['description']), false) ?></p>
                        <?php endif ?>
                    <?php endif ?>
                </article>
            </li>
        <?php endforeach ?>
    </ol>
<?php endif ?>

<?= $this->endSection() ?>
