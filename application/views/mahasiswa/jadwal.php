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
                    <h4 class="fw-bold">Jadwal Kuliah</h4>
                    <p class="text-muted mb-0">
                        Daftar jadwal perkuliahan berdasarkan KRS yang telah disetujui.
                    </p>
                </div>

                <?php if (!empty($jadwal)): ?>

                    <?php
                    $hari_aktif = null;
                    $no = 1;
                    ?>

                    <?php foreach ($jadwal as $item): ?>

                        <?php if ($hari_aktif !== $item['hari']): ?>

                            <?php if ($hari_aktif !== null): ?>
                                </tbody>
                                </table>
                                </div>
                                </div>
                                </div>
                            <?php endif; ?>

                            <?php $hari_aktif = $item['hari']; ?>
                            <?php $no = 1; ?>

                            <div class="card border-0 shadow-sm mb-4">

                                <div class="card-header bg-white py-3">
                                    <h6 class="fw-bold mb-0">
                                        <i class="bi bi-calendar-week me-2"></i>
                                        <?= html_escape($item['hari']); ?>
                                    </h6>
                                </div>

                                <div class="card-body">
                                    <div class="table-responsive">

                                        <table class="table table-hover table-bordered align-middle">

                                            <thead class="table-light">
                                                <tr>
                                                    <th>No.</th>
                                                    <th>Waktu</th>
                                                    <th>Kode MK</th>
                                                    <th>Mata Kuliah</th>
                                                    <th>SKS</th>
                                                    <th>Dosen</th>
                                                    <th>Ruangan</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                        <?php endif; ?>

                        <tr>
                            <td><?= $no++; ?></td>

                            <td>
                                <?= html_escape(substr($item['jam_mulai'], 0, 5)); ?>
                                -
                                <?= html_escape(substr($item['jam_selesai'], 0, 5)); ?>
                            </td>

                            <td><?= html_escape($item['kode_mk']); ?></td>

                            <td><?= html_escape($item['nama_mk']); ?></td>

                            <td><?= (int) $item['sks']; ?></td>

                            <td><?= html_escape($item['dosen']); ?></td>

                            <td>
                                <span class="badge bg-light text-dark">
                                    <?= html_escape($item['ruangan']); ?>
                                </span>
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

                            <i class="bi bi-calendar-x fs-1 text-muted"></i>

                            <p class="text-muted mt-3 mb-0">
                                Belum ada jadwal kuliah yang tersedia.
                            </p>

                            <small class="text-muted">
                                Pastikan KRS sudah disetujui dan jadwal mata kuliah telah ditambahkan.
                            </small>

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