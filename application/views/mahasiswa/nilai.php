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
                    <h4 class="fw-bold">Nilai Akademik</h4>
                    <p class="text-muted mb-0">
                        Daftar hasil nilai mata kuliah yang telah diperoleh.
                    </p>
                </div>

                <?php if (!empty($nilai)): ?>

                    <?php
                    $semester_aktif = null;
                    ?>

                    <?php foreach ($nilai as $item): ?>

                        <?php if ($semester_aktif !== $item['semester']): ?>

                            <?php if ($semester_aktif !== null): ?>
                                </tbody>
                                </table>
                                </div>
                                </div>
                                </div>
                            <?php endif; ?>

                            <?php $semester_aktif = $item['semester']; ?>

                            <div class="card border-0 shadow-sm mb-4">

                                <div class="card-header bg-white py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi bi-award me-2"></i>
                                        Semester <?= (int) $item['semester']; ?>
                                        <span class="text-muted">
                                            (<?= html_escape($item['tahun_ajaran']); ?>)
                                        </span>
                                    </h6>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-hover table-bordered align-middle">

                                            <thead class="table-light">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Kode MK</th>
                                                    <th>Nama Mata Kuliah</th>
                                                    <th>SKS</th>
                                                    <th>Nilai Angka</th>
                                                    <th>Nilai Huruf</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                            <?php $no = 1; ?>

                                        <?php endif; ?>

                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= html_escape($item['kode_mk']); ?></td>
                                            <td><?= html_escape($item['nama_mk']); ?></td>
                                            <td><?= (int) $item['sks']; ?></td>

                                            <td>
                                                <?= $item['nilai_angka'] !== null
                                                    ? html_escape($item['nilai_angka'])
                                                    : '-'; ?>
                                            </td>

                                            <td>
                                                <?php if ($item['nilai_huruf'] !== null): ?>
                                                    <span class="badge bg-success">
                                                        <?= html_escape($item['nilai_huruf']); ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">
                                                        Belum tersedia
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>

                    <?php endforeach; ?>

                    </tbody>
                    </table>
                    </div>
                    </div>
                    </div>

                <?php else: ?>

                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">

                            <i class="bi bi-award fs-1 text-muted"></i>

                            <p class="text-muted mt-3 mb-0">
                                Belum ada nilai akademik yang tersedia.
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