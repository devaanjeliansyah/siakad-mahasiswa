<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title; ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

    <?php $this->load->view('partials/navbar'); ?>

    <div class="container-fluid">
        <div class="row">

            <?php $this->load->view('partials/sidebar'); ?>

            <main class="main-content col">

                <?php $this->load->view('partials/header'); ?>

                <!-- Statistik -->
                <div class="row g-3 mb-4">

                    <div class="col-12 col-sm-6 col-xl-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p>Total Mahasiswa</p>
                                    <h3><?= $total; ?></h3>
                                </div>
                                <div class="stat-icon bg-primary-subtle text-primary">
                                    <i class="bi bi-people"></i>
                                </div>
                            </div>
                            <small>Jumlah seluruh mahasiswa</small>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p>Mahasiswa Aktif</p>
                                    <h3><?= $aktif; ?></h3>
                                </div>
                                <div class="stat-icon bg-success-subtle text-success">
                                    <i class="bi bi-person-check"></i>
                                </div>
                            </div>
                            <small>Mahasiswa berstatus aktif</small>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-xl-4">
                        <div class="stat-card">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <p>Mahasiswa Cuti</p>
                                    <h3><?= $cuti; ?></h3>
                                </div>
                                <div class="stat-icon bg-warning-subtle text-warning">
                                    <i class="bi bi-person-dash"></i>
                                </div>
                            </div>
                            <small>Mahasiswa sedang cuti</small>
                        </div>
                    </div>

                </div>

                <!-- Tabel Mahasiswa -->
                <div class="content-card">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h5 class="fw-bold mb-1">Rincian Rekap Mahasiswa</h5>
                            <p class="text-secondary small mb-0">
                                Ringkasan seluruh data mahasiswa berdasarkan jurusan dan status.
                            </p>
                        </div>

                        <span class="badge text-bg-primary">
                            <?= $total; ?> Data
                        </span>
                    </div>

                    <div class="table-responsive">
                        <table class="table align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>NIM</th>
                                    <th>Nama Mahasiswa</th>
                                    <th>Jurusan</th>
                                    <th>Semester</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if (!empty($mahasiswa)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($mahasiswa as $m): ?>
                                    <tr>
                                        <td><?= $no++; ?></td>

                                        <td><?= html_escape($m['nim']); ?></td>

                                        <td class="fw-semibold">
                                            <?= html_escape($m['nama']); ?>
                                        </td>

                                        <td><?= html_escape($m['jurusan']); ?></td>

                                        <td>
                                            <span class="badge rounded-pill"
                                            style="background-color: #f3dce5; color: #813b56;">
                                            Semester <?= (int) $m['semester']; ?>
                                        </span>
                                        </td>

                                        <td>
                                            <?php if ($m['status'] == 'Aktif'): ?>
                                                <span class="badge text-bg-success">Aktif</span>

                                            <?php elseif ($m['status'] == 'Cuti'): ?>
                                                <span class="badge text-bg-warning">Cuti</span>

                                            <?php else: ?>
                                                <span class="badge text-bg-secondary">
                                                    <?= html_escape($m['status']); ?>
                                                </span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <a href="<?= site_url('dashboard/edit/' . $m['id']); ?>"
                                               class="btn btn-sm btn-warning">
                                                <i class="bi bi-pencil-square"></i> Edit
                                            </a>

                                            <a href="<?= site_url('dashboard/hapus/' . $m['id']); ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Yakin ingin menghapus data mahasiswa ini?');">
                                                <i class="bi bi-trash"></i> Hapus
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>

                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-secondary py-4">
                                            Belum ada data mahasiswa.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                        </table>
                    </div>

                </div>

                <?php $this->load->view('partials/footer'); ?>

            </main>
        </div>
    </div>

    <?php $this->load->view('partials/scripts'); ?>

</body>
</html>