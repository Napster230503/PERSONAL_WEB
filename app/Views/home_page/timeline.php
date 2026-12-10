<?php if ($experiences === null || $experiences === []) : ?>
    <div class="surface info-panel" role="status">
        <p><?= $experiences === null ? 'Work experience is temporarily unavailable.' : 'No work experience has been added yet.' ?></p>
    </div>
    <?php return; ?>
<?php endif ?>

<?php $experienceHeading = $preview ? 'h3' : 'h2'; ?>
<ol class="experience-timeline">
    <?php foreach ($experiences as $experience) : ?>
        <?php
        $period = implode(' – ', array_filter([
            trim((string) $experience['tgl_mulai']),
            trim((string) $experience['tgl_akhir']),
        ], static fn (string $date): bool => $date !== ''));
        $company = trim((string) $experience['nama_instansi']) ?: 'Work experience';
        $role = trim((string) $experience['jabatan']);
        $description = trim((string) $experience['deskripsi']);
        ?>
        <li class="timeline-item">
            <div class="surface timeline-card">
                <div class="timeline-heading">
                    <div>
                        <<?= $experienceHeading ?>><?= esc($company) ?></<?= $experienceHeading ?>>
                        <?php if ($role !== '') : ?>
                            <p class="timeline-role"><?= esc($role) ?></p>
                        <?php endif ?>
                    </div>
                    <?php if ($period !== '') : ?>
                        <span class="timeline-period"><?= esc($period) ?></span>
                    <?php endif ?>
                </div>
                <?php if ($description !== '') : ?>
                    <p class="timeline-description<?= $preview ? ' timeline-preview' : '' ?>"><?= nl2br(esc($description), false) ?></p>
                <?php endif ?>
            </div>
        </li>
    <?php endforeach ?>
</ol>
