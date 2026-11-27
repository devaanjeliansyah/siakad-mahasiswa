<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= html_escape($title); ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= base_url('assets/css/style.css'); ?>" rel="stylesheet">
</head>
<body>

<?php $this->load->view('partials/navbar'); ?>

<div class="container-fluid">
    <div class="row">

        <?php $this->load->view('partials/sidebar'); ?>

        <main class="main-content col">

      

            <div class="container-fluid py-3">
            <?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        <?= $this->session->flashdata('success'); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-circle-fill me-2"></i>
        <?= $this->session->flashdata('error'); ?>

        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

                <div class="mb-4">
                    <h4 class="fw-bold">Kartu Rencana Studi</h4>
                    <p class="text-muted">
                        Pilih mata kuliah yang ingin kamu ambil.
                    </p>
                </div>

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row g-3">

                            <div class="col-md-6">
                                <small class="text-muted">Nama Mahasiswa</small>
                                <h6 class="fw-semibold mb-0">
                                    <?= html_escape($mahasiswa['nama']); ?>
                                </h6>
                            </div>

                            <div class="col-md-6">
                                <small class="text-muted">Program Studi</small>
                                <h6 class="fw-semibold mb-0">
                                    <?= html_escape($mahasiswa['jurusan']); ?>
                                </h6>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-book me-2"></i>
                            Daftar Mata Kuliah
                        </h6>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($mata_kuliah)): ?>

                            <form action="<?= site_url('mahasiswa/simpan_krs'); ?>" method="post">
                            <?php
                                $selected_ids = array_map(
                                    'intval',
                                    array_column($detail_krs, 'mata_kuliah_id')
                                );

                                $krs_disetujui = isset($krs['status'])
                                    && $krs['status'] === 'Disetujui';
                                ?>
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle">

                                        <thead>
                                            <tr>
                                                <th>Pilih</th>
                                                <th>Kode MK</th>
                                                <th>Nama Mata Kuliah</th>
                                                <th>SKS</th>
                                                <th>Semester</th>
                                                <th>Dosen</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php foreach ($mata_kuliah as $mk): ?>
                                                <tr>
                                                    <td>
                                                        <input
                                                        type="checkbox"
                                                        class="form-check-input"
                                                        name="mata_kuliah[]"
                                                        value="<?= $mk['id']; ?>"
                                                        <?= in_array((int) $mk['id'], $selected_ids, true) ? 'checked' : ''; ?>
                                                        <?= $krs_disetujui ? 'disabled' : ''; ?>
                                                    >
                                                    </td>

                                                    <td><?= html_escape($mk['kode_mk']); ?></td>

                                                    <td><?= html_escape($mk['nama_mk']); ?></td>

                                                    <td><?= $mk['sks']; ?></td>

                                                    <td><?= $mk['semester']; ?></td>

                                                    <td><?= html_escape($mk['dosen']); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>

                                    </table>
                                </div>

                             <?php if (!$krs_disetujui): ?>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-2"></i>
                            Simpan KRS
                        </button>
                    <?php endif; ?>

                            </form>

                        <?php else: ?>

                            <div class="text-center py-5">
                                <i class="bi bi-journal-x fs-1 text-muted"></i>
                                <p class="text-muted mt-3 mb-0">
                                    Belum ada mata kuliah untuk program studi kamu.
                                </p>
                            </div>

                        <?php endif; ?>

                    </div>
                </div>

            </div>

            <?php $this->load->view('partials/footer'); ?>

        </main>
    </div>
</div>

<?php $this->load->view('partials/scripts'); ?>

</body>
</html> 