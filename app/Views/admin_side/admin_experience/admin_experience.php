<?= $this->extend('layout/v_template') ?>

<?= $this->section('content') ?>

<?php
$success = session()->getFlashdata('success');
$error = session()->getFlashdata('error');
?>

<div class="container-fluid px-0 px-lg-3 pb-4">
    <header class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Pengalaman kerja</h1>
            <p class="text-body-secondary mb-0">Lihat riwayat kerja dan tambahkan pengalaman baru.</p>
        </div>
        <a href="#experience-form" class="btn btn-primary" id="addExperience">
            <i class="bi bi-plus-lg me-1" aria-hidden="true"></i> Tambah pengalaman
        </a>
    </header>

    <?php if ($success) : ?>
        <div class="alert alert-success d-flex align-items-center gap-2" role="status">
            <i class="bi bi-check-circle" aria-hidden="true"></i>
            <span><?= esc((string) $success) ?></span>
        </div>
    <?php endif ?>

    <?php if ($error) : ?>
        <div class="alert alert-danger" role="alert"><?= esc((string) $error) ?></div>
    <?php endif ?>

    <div class="row g-4 align-items-start">
        <section class="col-12 col-xl-8" aria-labelledby="experience-list-title">
            <div class="card rounded-3 shadow-sm mb-0">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3 p-3 p-lg-4">
                    <div>
                        <h2 class="h5 fw-semibold mb-1" id="experience-list-title">Daftar pengalaman</h2>
                        <p class="text-body-secondary small mb-0"><?= count($experience) ?> pengalaman tercatat</p>
                    </div>
                    <?php if ($experience !== []) : ?>
                        <div id="experienceSearchGroup" hidden>
                            <label class="visually-hidden" for="experienceSearch">Cari pengalaman</label>
                            <div class="input-group border border-2 border-secondary border-opacity-75 rounded">
                                <span class="input-group-text bg-body border-0"><i class="bi bi-search" aria-hidden="true"></i></span>
                                <input type="search" class="form-control border-0" id="experienceSearch"
                                       placeholder="Cari pengalaman…" aria-controls="tableExperience">
                            </div>
                        </div>
                    <?php endif ?>
                </div>

                <?php if ($experience === []) : ?>
                    <div class="card-body text-center py-5">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-3 bg-body-tertiary px-3 py-2 mb-3">
                            <i class="bi bi-briefcase fs-4 text-body-secondary" aria-hidden="true"></i>
                        </div>
                        <h3 class="h6 fw-semibold mb-1">Belum ada pengalaman</h3>
                        <p class="text-body-secondary mb-0">Isi formulir untuk menambahkan pengalaman pertama.</p>
                    </div>
                <?php else : ?>
                    <div class="overflow-auto" role="region" aria-labelledby="experience-list-title" tabindex="0">
                        <table class="table table-bordered table-striped table-hover align-middle mb-0" id="tableExperience"
                               style="min-width: 36rem; table-layout: fixed; --bs-table-border-color: var(--bs-secondary-border-subtle)">
                            <colgroup>
                                <col style="width: 38%">
                                <col style="width: 18%">
                                <col>
                                <col style="width: 8rem">
                            </colgroup>
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" class="ps-3 ps-lg-4">Jabatan dan instansi</th>
                                    <th scope="col">Periode</th>
                                    <th scope="col">Deskripsi tugas</th>
                                    <th scope="col" class="text-center">ACTION</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($experience as $exp) : ?>
                                    <?php
                                    $id = rawurlencode((string) $exp['id_experience']);
                                    $record = array_intersect_key($exp, array_flip(['tgl_mulai', 'tgl_akhir', 'nama_instansi', 'jabatan', 'deskripsi']));
                                    ?>
                                    <tr data-record="<?= esc(json_encode($record, JSON_INVALID_UTF8_SUBSTITUTE), 'attr') ?>"
                                        data-update-url="<?= esc(base_url('admin/experience/update/' . $id), 'attr') ?>"
                                        data-delete-url="<?= esc(base_url('admin/experience/delete/' . $id), 'attr') ?>">
                                        <td class="ps-3 ps-lg-4 py-3 text-break">
                                            <div class="fw-semibold"><?= esc((string) $exp['jabatan']) ?></div>
                                            <div class="small text-body-secondary"><?= esc((string) $exp['nama_instansi']) ?></div>
                                        </td>
                                        <td class="py-3 text-break">
                                            <div><?= esc((string) ($exp['tgl_mulai'] ?: '—')) ?></div>
                                            <?php if ($exp['tgl_akhir'] !== null && $exp['tgl_akhir'] !== '') : ?>
                                                <div class="text-body-secondary">– <?= esc((string) $exp['tgl_akhir']) ?></div>
                                            <?php endif ?>
                                        </td>
                                        <td class="py-3 text-break">
                                            <?= nl2br(esc((string) $exp['deskripsi']), false) ?>
                                        </td>
                                        <td class="py-3 text-center">
                                            <div class="d-flex justify-content-center gap-1">
                                                <button type="button" class="btn btn-outline-secondary btn-sm" data-experience-action="detail"
                                                        aria-label="Lihat detail" title="Lihat detail">
                                                    <i class="bi bi-eye" aria-hidden="true"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-primary btn-sm" data-experience-action="edit"
                                                        aria-label="Edit pengalaman" title="Edit pengalaman">
                                                    <i class="bi bi-pencil" aria-hidden="true"></i>
                                                </button>
                                                <button type="button" class="btn btn-outline-danger btn-sm" data-experience-action="delete"
                                                        aria-label="Hapus pengalaman" title="Hapus pengalaman">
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
            </div>
        </section>

        <section class="col-12 col-xl-4" id="experience-form" aria-labelledby="experience-form-title">
            <div class="card rounded-3 shadow-sm mb-0">
                <div class="card-header bg-body p-3 p-lg-4">
                    <h2 class="h5 fw-semibold mb-0" id="experience-form-title">Tambah pengalaman</h2>
                </div>
                <div class="card-body p-3 p-lg-4">
                    <form action="<?= esc(base_url('admin/experience/save'), 'attr') ?>" method="post" class="vstack gap-3" id="experienceEditor">
                        <?= csrf_field() ?>

                        <div>
                            <label class="form-label fw-medium" for="nama_instansi">Instansi atau perusahaan</label>
                            <input type="text" class="form-control border-2 border-secondary border-opacity-50" name="nama_instansi" id="nama_instansi" placeholder="Contoh: PT Nusantara">
                        </div>

                        <div>
                            <label class="form-label fw-medium" for="jabatan">Jabatan</label>
                            <input type="text" class="form-control border-2 border-secondary border-opacity-50" name="jabatan" id="jabatan" placeholder="Contoh: Web Developer">
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label class="form-label fw-medium" for="tgl_mulai">Tanggal mulai</label>
                                <input type="text" class="form-control border-2 border-secondary border-opacity-50" name="tgl_mulai" id="tgl_mulai" placeholder="Mar 2025">
                            </div>
                            <div class="col-12 col-sm-6">
                                <label class="form-label fw-medium" for="tgl_akhir">Tanggal akhir</label>
                                <input type="text" class="form-control border-2 border-secondary border-opacity-50" name="tgl_akhir" id="tgl_akhir" placeholder="Masih bekerja">
                            </div>
                        </div>

                        <div>
                            <label class="form-label fw-medium" for="deskripsi">Deskripsi tugas</label>
                            <textarea class="form-control border-2 border-secondary border-opacity-50" name="deskripsi" id="deskripsi" rows="4"
                                      placeholder="Ringkas tanggung jawab atau pencapaian Anda."></textarea>
                        </div>

                        <div class="d-flex flex-wrap justify-content-end gap-2 border-top pt-3 mt-1">
                            <button type="reset" class="btn btn-outline-secondary" id="resetExperience">Kosongkan</button>
                            <button type="submit" class="btn btn-primary">Simpan pengalaman</button>
                        </div>
                    </form>
                </div>
            </div>
        </section>
    </div>
</div>

<?php if ($experience !== []) : ?>
    <dialog class="border border-secondary-subtle rounded-3 shadow p-0 bg-body text-body"
            style="width: min(32rem, calc(100% - 2rem))" id="experienceDetails" aria-labelledby="experienceDetailsTitle">
        <div class="p-4">
            <h2 class="h5 mb-3" id="experienceDetailsTitle">Detail pengalaman</h2>
            <dl class="mb-4 text-break">
                <dt>Instansi atau perusahaan</dt>
                <dd data-detail-field="nama_instansi"></dd>
                <dt>Jabatan</dt>
                <dd data-detail-field="jabatan"></dd>
                <dt>Periode</dt>
                <dd data-detail-field="periode"></dd>
                <dt>Deskripsi tugas</dt>
                <dd data-detail-field="deskripsi" style="white-space: pre-wrap"></dd>
            </dl>
            <form method="dialog" class="text-end">
                <button class="btn btn-outline-secondary" autofocus>Tutup</button>
            </form>
        </div>
    </dialog>

    <dialog class="border border-secondary-subtle rounded-3 shadow p-0 bg-body text-body"
            style="width: min(28rem, calc(100% - 2rem))" id="experienceDelete" aria-labelledby="experienceDeleteTitle"
            aria-describedby="experienceDeleteMessage">
        <div class="p-4">
            <h2 class="h5 mb-2" id="experienceDeleteTitle">Hapus pengalaman?</h2>
            <p id="experienceDeleteMessage">Entri <strong id="experienceDeleteName" class="text-break"></strong> akan dihapus dari daftar dan halaman publik.</p>
            <form method="post" id="experienceDeleteForm" class="d-flex justify-content-end gap-2">
                <?= csrf_field() ?>
                <button class="btn btn-outline-secondary" formmethod="dialog" autofocus>Batal</button>
                <button class="btn btn-danger">Hapus pengalaman</button>
            </form>
        </div>
    </dialog>
<?php endif ?>

<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script src="<?= esc(base_url('assets/js/admin_side/experience/experience.js'), 'attr') ?>"></script>
<?= $this->endSection() ?>
