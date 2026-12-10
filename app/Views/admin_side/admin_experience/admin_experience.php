<?= $this->extend('layout/v_template') ?>
<?= $this->section('title') ?>Admin Experience<?= $this->endSection() ?>
<?= $this->section('content') ?>

<div class="admin-page">
    <header class="page-heading admin-heading">
        <div>
            <span class="feature-icon feature-blue"><i class="bi bi-briefcase" aria-hidden="true"></i></span>
            <h1>Pengalaman kerja</h1>
            <p>Kelola riwayat kerja yang ditampilkan di portofolio.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="<?= esc(base_url('admin/experience') . '#experience-form', 'attr') ?>" class="btn btn-primary" id="addExperience">
                <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah perusahaan
            </a>
            <?php if ($companies !== []) : ?>
                <a href="<?= esc(base_url('admin/experience') . '?mode=position#experience-form', 'attr') ?>" class="btn btn-outline-primary" id="addPosition">
                    <i class="bi bi-plus-lg" aria-hidden="true"></i> Tambah jabatan
                </a>
            <?php endif ?>
        </div>
    </header>

    <?= view('layout/notifications') ?>

    <div class="admin-grid">
        <section class="surface admin-list" aria-labelledby="experience-list-title">
            <div class="admin-card-header admin-table-toolbar">
                <div>
                    <h2 class="mb-1" id="experience-list-title">Daftar pengalaman</h2>
                    <p class="text-body-secondary small mb-0"><?= count($experience) ?> pengalaman tercatat</p>
                </div>
                <?php if ($experience !== []) : ?>
                    <div id="experienceSearchGroup" hidden>
                        <label class="visually-hidden" for="experienceSearch">Cari pengalaman</label>
                        <div class="experience-search">
                            <i class="bi bi-search" aria-hidden="true"></i>
                            <input type="search" class="form-control" id="experienceSearch"
                                   placeholder="Cari pengalaman…" aria-controls="tableExperience">
                        </div>
                    </div>
                <?php endif ?>
            </div>

            <?php if ($experience === []) : ?>
                <div class="text-center px-3 py-5">
                    <span class="feature-icon feature-blue mb-3"><i class="bi bi-briefcase" aria-hidden="true"></i></span>
                    <h3 class="h6 fw-semibold mb-1">Belum ada pengalaman</h3>
                    <p class="text-body-secondary mb-0">Isi formulir untuk menambahkan pengalaman pertama.</p>
                </div>
            <?php else : ?>
                <div class="experience-table-region" role="region" aria-labelledby="experience-list-title" tabindex="0">
                    <table class="table table-striped table-hover align-middle experience-table" id="tableExperience">
                        <colgroup>
                            <col style="width: 38%">
                            <col style="width: 18%">
                            <col>
                            <col style="width: 9.5rem">
                        </colgroup>
                        <thead>
                            <tr>
                                <th scope="col" class="ps-3 ps-lg-4">Jabatan dan instansi</th>
                                <th scope="col">Periode</th>
                                <th scope="col">Deskripsi tugas</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($experience as $exp) : ?>
                                <?php
                                $id = rawurlencode((string) $exp['id_experience']);
                                $record = array_intersect_key($exp, array_flip(['tgl_mulai', 'tgl_akhir', 'nama_instansi', 'jabatan', 'deskripsi', 'open']));
                                ?>
                                <tr data-record="<?= esc(json_encode($record, JSON_INVALID_UTF8_SUBSTITUTE), 'attr') ?>"
                                    data-update-url="<?= esc(base_url('admin/experience/update/' . $id), 'attr') ?>"
                                    data-end-url="<?= esc(base_url('admin/experience/end/' . $id), 'attr') ?>"
                                    data-delete-url="<?= esc(base_url('admin/experience/delete/' . $id), 'attr') ?>">
                                    <td class="ps-3 ps-lg-4 py-3 text-break">
                                        <div class="fw-semibold"><?= esc((string) $exp['jabatan']) ?></div>
                                        <div class="small text-body-secondary"><?= esc((string) $exp['nama_instansi']) ?></div>
                                    </td>
                                    <td class="py-3 text-break">
                                        <div><?= esc((string) ($exp['tgl_mulai'] ?: '—')) ?></div>
                                        <?php if ($exp['open']) : ?>
                                            <span class="status-pill status-active">Masih bekerja</span>
                                        <?php else : ?>
                                            <div class="text-body-secondary">– <?= esc((string) $exp['tgl_akhir']) ?></div>
                                        <?php endif ?>
                                    </td>
                                    <td class="py-3 text-break">
                                        <div class="table-description"><?= nl2br(esc((string) $exp['deskripsi']), false) ?></div>
                                    </td>
                                    <td class="py-3 text-center">
                                        <div class="d-flex justify-content-center gap-1">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" data-experience-action="detail"
                                                    aria-label="Lihat detail" title="Lihat detail">
                                                <i class="bi bi-eye" aria-hidden="true"></i>
                                            </button>
                                            <button type="button" class="btn btn-outline-primary btn-sm" data-experience-action="edit"
                                                    aria-label="Edit jabatan" title="Edit jabatan">
                                                <i class="bi bi-pencil" aria-hidden="true"></i>
                                            </button>
                                            <?php if ($exp['open']) : ?>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" data-experience-action="end"
                                                        aria-label="Akhiri jabatan" title="Akhiri jabatan">
                                                    <i class="bi bi-check-circle" aria-hidden="true"></i>
                                                </button>
                                            <?php endif ?>
                                            <button type="button" class="btn btn-outline-danger btn-sm" data-experience-action="delete"
                                                    aria-label="Hapus jabatan" title="Hapus jabatan">
                                                <i class="bi bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                    <p class="text-body-secondary text-center px-3 py-4 mb-0" id="experienceNoResults" role="status" hidden>
                        Tidak ada pengalaman yang cocok.
                    </p>
                </div>
            <?php endif ?>
        </section>

        <section class="surface admin-editor" id="experience-form" aria-labelledby="experience-form-title">
            <div class="admin-card-header">
                <h2 id="experience-form-title"><?= $addingPosition ? 'Tambah jabatan' : 'Tambah perusahaan' ?></h2>
            </div>
            <div class="p-3 p-lg-4">
                <form action="<?= esc(base_url('admin/experience/save'), 'attr') ?>" method="post" class="vstack gap-3" id="experienceEditor">
                    <?= csrf_field() ?>

                    <?php if ($companies !== []) : ?>
                        <div id="existingCompanyField" <?= $addingPosition ? '' : 'hidden' ?>>
                            <label class="form-label fw-medium" for="existingCompany">Instansi atau perusahaan</label>
                            <select class="form-select" id="existingCompany" name="company_position_id" <?= $addingPosition ? 'required' : 'disabled' ?>>
                                <option value="">Pilih perusahaan yang sudah terdaftar</option>
                                <?php foreach ($companies as $companyId => $company) : ?>
                                    <option value="<?= esc((string) $companyId, 'attr') ?>"
                                            data-open-positions="<?= esc(json_encode($company['openPositions'], JSON_INVALID_UTF8_SUBSTITUTE), 'attr') ?>"><?= esc($company['name']) ?></option>
                                <?php endforeach ?>
                            </select>
                        </div>
                    <?php endif ?>

                    <div id="companyNameField" <?= $addingPosition ? 'hidden' : '' ?>>
                        <label class="form-label fw-medium" for="nama_instansi">Instansi atau perusahaan</label>
                        <input type="text" class="form-control" name="nama_instansi" id="nama_instansi" maxlength="255"
                               <?= $addingPosition ? 'disabled' : 'required' ?>>
                    </div>

                    <div>
                        <label class="form-label fw-medium" for="jabatan">Jabatan</label>
                        <input type="text" class="form-control" name="jabatan" id="jabatan" maxlength="255" required>
                    </div>

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-medium" for="tgl_mulai">Tanggal mulai</label>
                            <input type="text" class="form-control" name="tgl_mulai" id="tgl_mulai" aria-describedby="experienceDateHelp" maxlength="50" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-medium" for="tgl_akhir">Tanggal akhir</label>
                            <input type="text" class="form-control" name="tgl_akhir" id="tgl_akhir" aria-describedby="experienceDateHelp" maxlength="50">
                        </div>
                    </div>
                    <p class="form-text mt-0 mb-0" id="experienceDateHelp">Gunakan YYYY-MM-DD atau YYYY-MM.</p>
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="currently_working" value="1" id="currentlyWorking">
                        <label class="form-check-label" for="currentlyWorking">Masih bekerja</label>
                    </div>

                    <div>
                        <label class="form-label fw-medium" for="deskripsi">Deskripsi tugas</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" rows="4"
                                  placeholder="Ringkas tanggung jawab atau pencapaian Anda."></textarea>
                    </div>

                    <?php if ($companies !== []) : ?>
                        <fieldset class="border rounded p-3" id="previousPositionFields" hidden disabled>
                            <legend class="float-none w-auto px-1 mb-1 form-label">Perpindahan jabatan</legend>
                            <label class="form-label" for="previousPosition">Akhiri jabatan sebelumnya</label>
                            <select class="form-select" id="previousPosition" name="previous_position_id">
                                <option value="">Biarkan jabatan lama tetap aktif</option>
                            </select>
                            <div class="mt-3" id="previousEndField" hidden>
                                <label class="form-label" for="previousEnd">Tanggal akhir jabatan sebelumnya</label>
                                <input class="form-control" type="text" id="previousEnd" name="previous_end_date"
                                       aria-describedby="previousEndHelp" maxlength="50" disabled>
                                <p class="form-text mb-0" id="previousEndHelp">Jabatan yang dipilih akan diakhiri saat Anda menyimpan. Gunakan YYYY-MM-DD atau YYYY-MM.</p>
                            </div>
                        </fieldset>
                    <?php endif ?>

                    <div class="d-flex flex-wrap justify-content-end gap-2 border-top pt-3 mt-1">
                        <button type="reset" class="btn btn-outline-secondary" id="resetExperience"><?= $addingPosition ? 'Batal' : 'Kosongkan' ?></button>
                        <button type="submit" class="btn btn-primary">Simpan jabatan</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<?php if ($experience !== []) : ?>
    <dialog class="surface portfolio-dialog" id="experienceDetails" aria-labelledby="experienceDetailsTitle">
        <h2 class="h5 mb-3" id="experienceDetailsTitle">Detail pengalaman</h2>
        <dl class="mb-4 text-break">
            <dt>Instansi atau perusahaan</dt>
            <dd data-detail-field="nama_instansi"></dd>
            <dt>Jabatan</dt>
            <dd data-detail-field="jabatan"></dd>
            <dt>Periode</dt>
            <dd data-detail-field="periode"></dd>
            <dt>Deskripsi tugas</dt>
            <dd data-detail-field="deskripsi"></dd>
        </dl>
        <form method="dialog" class="text-end">
            <button class="btn btn-outline-secondary" autofocus>Tutup</button>
        </form>
    </dialog>

    <dialog class="surface portfolio-dialog" id="experienceEnd" aria-labelledby="experienceEndTitle">
        <h2 class="h5 mb-2" id="experienceEndTitle">Akhiri jabatan</h2>
        <p id="experienceEndName" class="text-break"></p>
        <form method="post" id="experienceEndForm">
            <?= csrf_field() ?>
            <label for="experienceEndDate" class="form-label">Tanggal akhir</label>
            <input class="form-control" type="text" id="experienceEndDate" name="end_date"
                   aria-describedby="experienceEndHelp" maxlength="50" required autofocus>
            <p class="form-text" id="experienceEndHelp">Gunakan YYYY-MM-DD atau YYYY-MM.</p>
            <div class="d-flex flex-wrap justify-content-end gap-2">
                <button type="button" class="btn btn-outline-secondary" id="cancelExperienceEnd">Batal</button>
                <button type="submit" class="btn btn-primary">Konfirmasi akhir jabatan</button>
            </div>
        </form>
    </dialog>

    <dialog class="surface portfolio-dialog" id="experienceDelete" aria-labelledby="experienceDeleteTitle"
            aria-describedby="experienceDeleteMessage">
        <h2 class="h5 mb-2" id="experienceDeleteTitle">Hapus jabatan?</h2>
        <p id="experienceDeleteMessage">Jabatan <strong id="experienceDeleteName" class="text-break"></strong> akan dihapus dari daftar dan halaman publik.</p>
        <form method="post" id="experienceDeleteForm" class="d-flex justify-content-end gap-2">
            <?= csrf_field() ?>
            <button class="btn btn-outline-secondary" formmethod="dialog" autofocus>Batal</button>
            <button class="btn btn-danger">Hapus jabatan</button>
        </form>
    </dialog>
<?php endif ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script defer src="<?= esc(base_url('assets/vendor/jquery-3.7.1.min.js'), 'attr') ?>"></script>
<script defer src="<?= esc(base_url('assets/vendor/jquery.dataTables-1.13.7.min.js'), 'attr') ?>"></script>
<script defer src="<?= esc(base_url('assets/vendor/dataTables.bootstrap5-1.13.7.min.js'), 'attr') ?>"></script>
<script defer src="<?= esc(base_url('assets/js/admin_side/experience/experience.js'), 'attr') ?>"></script>
<?= $this->endSection() ?>
