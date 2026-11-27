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

                <h5 class="fw-bold mb-4">
                    Form Tambah Jadwal Kuliah
                </h5>

                <?php if ($this->session->flashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= $this->session->flashdata('error'); ?>
                    </div>
                <?php endif; ?>

                <form action="<?= site_url('dashboard/simpan_jadwal'); ?>" method="post">

                    <div class="mb-3">
                        <label class="form-label">Mata Kuliah</label>

                        <select name="mata_kuliah_id" class="form-select" required>
                            <option value="">-- Pilih Mata Kuliah --</option>

                            <?php foreach ($mata_kuliah as $mk): ?>
                                <option value="<?= (int) $mk['id']; ?>">
                                    <?= html_escape($mk['kode_mk']); ?> -
                                    <?= html_escape($mk['nama_mk']); ?>
                                    (Semester <?= (int) $mk['semester']; ?>)
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hari</label>

                        <select name="hari" class="form-select" required>
                            <option value="">-- Pilih Hari --</option>
                            <?php foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari): ?>
                                <option value="<?= $hari; ?>">
                                    <?= $hari; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Mulai</label>
                            <input type="time" name="jam_mulai"
                                   class="form-control" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Jam Selesai</label>
                            <input type="time" name="jam_selesai"
                                   class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Ruangan</label>
                        <input type="text" name="ruangan"
                               class="form-control"
                               placeholder="Contoh: Lab Komputer 1"
                               required>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i>
                            Simpan Jadwal
                        </button>

                        <a href="<?= site_url('dashboard/jadwal'); ?>"
                           class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>

                </form>

            </div>

            <?php $this->load->view('partials/footer'); ?>

        </main>
    </div>
</div>

<?php $this->load->view('partials/scripts'); ?>

</body>
</html>