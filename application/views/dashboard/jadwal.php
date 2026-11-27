<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= html_escape($title); ?></title>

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

            <div class="content-card mb-4">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                    <p class="text-secondary small mb-0">
                        Kelola jadwal perkuliahan mahasiswa berdasarkan mata kuliah.
                    </p>

                    <a href="<?= site_url('dashboard/tambah_jadwal'); ?>"
                       class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>
                        Tambah Jadwal
                    </a>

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

                <h5 class="fw-bold mb-3">
                    <i class="bi bi-calendar-week me-2"></i>
                    Daftar Jadwal Kuliah
                </h5>

                <?php if (!empty($jadwal)): ?>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Hari</th>
                                    <th>Kode MK</th>
                                    <th>Mata Kuliah</th>
                                    <th>Semester</th>
                                    <th>Dosen</th>
                                    <th>Waktu</th>
                                    <th>Ruangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($jadwal as $index => $item): ?>

                                    <tr>
                                        <td><?= $index + 1; ?></td>

                                        <td>
                                            <span class="badge bg-light text-dark">
                                                <?= html_escape($item['hari']); ?>
                                            </span>
                                        </td>

                                        <td>
                                            <?= html_escape($item['kode_mk']); ?>
                                        </td>

                                        <td>
                                            <?= html_escape($item['nama_mk']); ?>
                                        </td>

                                        <td>
                                            Semester <?= (int) $item['semester']; ?>
                                        </td>

                                        <td>
                                            <?= html_escape($item['dosen']); ?>
                                        </td>

                                        <td>
                                            <?= html_escape(substr($item['jam_mulai'], 0, 5)); ?>
                                            -
                                            <?= html_escape(substr($item['jam_selesai'], 0, 5)); ?>
                                        </td>

                                        <td>
                                            <?= html_escape($item['ruangan']); ?>
                                        </td>

                                       <td>
                                        <div class="d-flex gap-2">

                                            <a href="<?= site_url('dashboard/edit_jadwal/' . $item['id']); ?>"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit jadwal">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>

                                            <a href="<?= site_url('dashboard/hapus_jadwal/' . $item['id']); ?>"
                                            class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus jadwal ini?');"
                                            title="Hapus jadwal">
                                                <i class="bi bi-trash"></i>
                                            </a>

                                        </div>
                                    </td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>

                        </table>

                    </div>

                <?php else: ?>

                    <div class="text-center py-5">
                        <i class="bi bi-calendar-x fs-1 text-secondary"></i>

                        <p class="text-secondary mt-3 mb-1">
                            Belum ada jadwal kuliah.
                        </p>

                        <small class="text-secondary">
                            Klik tombol Tambah Jadwal untuk menambahkan jadwal baru.
                        </small>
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