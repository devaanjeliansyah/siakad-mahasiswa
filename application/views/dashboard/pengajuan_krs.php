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

                <div class="mb-4">
                    <h4 class="fw-bold">Pengajuan KRS Mahasiswa</h4>
                    <p class="text-muted mb-0">
                        Periksa dan setujui pengajuan KRS mahasiswa.
                    </p>
                </div>

                <?php if ($this->session->flashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= $this->session->flashdata('success'); ?>
                    </div>
                <?php endif; ?>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($pengajuan)): ?>

                    <?php foreach ($pengajuan as $item): ?>

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                    <div>
                                        <h6 class="fw-bold mb-1">
                                            <?= html_escape($item['nama']); ?>
                                        </h6>
                                        <small class="text-muted">
                                            NIM: <?= html_escape($item['nim']); ?>
                                        </small>
                                    </div>

                                    <?php if ($item['status'] == 'Disetujui'): ?>
                                        <span class="badge bg-success">Disetujui</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Draft</span>
                                    <?php endif; ?>

                                </div>

                                <small class="text-muted">
                                    Semester <?= (int) $item['semester']; ?>
                                    · <?= html_escape($item['tahun_ajaran']); ?>
                                </small>
                            </div>

                            <div class="card-body">

                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover align-middle">

                                        <thead class="table-light">
                                            <tr>
                                                <th>No</th>
                                                <th>Kode MK</th>
                                                <th>Mata Kuliah</th>
                                                <th>SKS</th>
                                                <th>Dosen</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            <?php if (!empty($item['detail'])): ?>
                                                <?php $no = 1; ?>

                                                <?php foreach ($item['detail'] as $mk): ?>
                                                    <tr>
                                                        <td><?= $no++; ?></td>
                                                        <td><?= html_escape($mk['kode_mk']); ?></td>
                                                        <td><?= html_escape($mk['nama_mk']); ?></td>
                                                        <td><?= (int) $mk['sks']; ?></td>
                                                        <td><?= html_escape($mk['dosen']); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>

                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="5" class="text-center text-muted">
                                                        Belum ada mata kuliah.
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>

                                    </table>
                                </div>

                                <?php if ($item['status'] == 'Draft' && !empty($item['detail'])): ?>
                                    <div class="text-end">
                                        <a href="<?= site_url('dashboard/setujui_krs/' . $item['id']); ?>"
                                           class="btn btn-success"
                                           onclick="return confirm('Setujui KRS mahasiswa ini?')">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Setujui KRS
                                        </a>
                                    </div>
                                <?php endif; ?>

                            </div>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="bi bi-journal-x fs-1 text-muted"></i>
                            <p class="text-muted mt-3 mb-0">
                                Belum ada pengajuan KRS mahasiswa.
                            </p>
                        </div>
                    </div>

                <?php endif; ?>

            </div>

            <?php $this->load->view('partials/footer'); ?>
        </main>

    </div>
</div>

<?php $this->load->view('partials/scripts'); ?>

</body>
</html>