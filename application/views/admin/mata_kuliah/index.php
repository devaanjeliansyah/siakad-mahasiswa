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

                <div class="content-card">

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">

                        <div>
                            <h5 class="fw-bold mb-1">
                                <i class="bi bi-book me-2"></i>
                                Daftar Mata Kuliah
                            </h5>

                            <p class="text-secondary small mb-0">
                                Kelola daftar mata kuliah yang tersedia untuk mahasiswa.
                            </p>
                        </div>

                        <a href="<?= site_url('mata_kuliah/tambah'); ?>"
                           class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            Tambah Mata Kuliah
                        </a>

                    </div>

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= html_escape($this->session->flashdata('success')); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= html_escape($this->session->flashdata('error')); ?>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode MK</th>
                                    <th>Nama Mata Kuliah</th>
                                    <th>Program Studi</th>
                                    <th>SKS</th>
                                    <th>Semester</th>
                                    <th>Dosen</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php if (!empty($mata_kuliah)): ?>

                                    <?php $no = 1; ?>

                                    <?php foreach ($mata_kuliah as $mk): ?>

                                        <tr>
                                            <td><?= $no++; ?></td>

                                            <td>
                                                <?= html_escape($mk['kode_mk']); ?>
                                            </td>

                                            <td class="fw-semibold">
                                                <?= html_escape($mk['nama_mk']); ?>
                                            </td>

                                            <td>
                                                <?= html_escape($mk['prodi']); ?>
                                            </td>

                                            <td>
                                                <?= (int) $mk['sks']; ?> SKS
                                            </td>

                                            <td>
                                                Semester <?= (int) $mk['semester']; ?>
                                            </td>

                                            <td>
                                                <?= html_escape($mk['dosen']); ?>
                                            </td>

                                            <td>
                                                <div class="d-flex gap-1">

                                                    <a href="<?= site_url('mata_kuliah/edit/' . $mk['id']); ?>"
                                                       class="btn btn-sm btn-warning">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>

                                                    <a href="<?= site_url('mata_kuliah/hapus/' . $mk['id']); ?>"
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Yakin ingin menghapus mata kuliah ini?');">
                                                        <i class="bi bi-trash"></i>
                                                    </a>

                                                </div>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                <?php else: ?>

                                    <tr>
                                        <td colspan="8"
                                            class="text-center text-secondary py-4">
                                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                            Belum ada data mata kuliah.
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