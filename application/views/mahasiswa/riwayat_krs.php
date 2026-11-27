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
                    <h4 class="fw-bold">Riwayat KRS</h4>
                    <p class="text-muted mb-0">
                        Daftar riwayat pengambilan mata kuliah.
                    </p>
                </div>

                <?php if (!empty($riwayat)): ?>

                    <?php foreach ($riwayat as $item): ?>

                        <div class="card border-0 shadow-sm mb-4">

                            <div class="card-header bg-white py-3">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                    <h6 class="fw-bold mb-0">
                                        <i class="bi bi-journal-text me-2"></i>
                                        Semester <?= $item['semester']; ?>
                                        <span class="text-muted">
                                            (<?= html_escape($item['tahun_ajaran']); ?>)
                                        </span>
                                    </h6>

                                    <?php if ($item['status'] == 'Disetujui'): ?>
                                        <span class="badge bg-success">
                                            Disetujui
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">
                                            Draft
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <small class="text-muted">
                                    Tanggal pengajuan:
                                    <?= date('d-m-Y', strtotime($item['created_at'])); ?>
                                </small>
                            </div>

                            <div class="card-body">

                                <h6 class="fw-bold mb-3">
                                    Mata Kuliah yang Diambil
                                </h6>

                                <?php if (!empty($item['detail'])): ?>

                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered align-middle">

                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode MK</th>
                                                    <th>Nama Mata Kuliah</th>
                                                    <th>SKS</th>
                                                    <th>Semester MK</th>
                                                    <th>Dosen Pengampu</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                <?php $no = 1; ?>

                                                <?php foreach ($item['detail'] as $mk): ?>
                                                    <tr>
                                                        <td><?= $no++; ?></td>
                                                        <td><?= html_escape($mk['kode_mk']); ?></td>
                                                        <td><?= html_escape($mk['nama_mk']); ?></td>
                                                        <td><?= (int) $mk['sks']; ?></td>
                                                        <td><?= (int) $mk['semester']; ?></td>
                                                        <td><?= html_escape($mk['dosen']); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>

                                            </tbody>

                                        </table>
                                    </div>

                                <?php else: ?>

                                    <p class="text-muted mb-0">
                                        Belum ada mata kuliah yang tercatat.
                                    </p>

                                <?php endif; ?>

                            </div>
                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">

                            <i class="bi bi-journal-x fs-1 text-muted"></i>

                            <p class="text-muted mt-3 mb-0">
                                Belum ada riwayat KRS.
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