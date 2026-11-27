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

            <div class="content-card">

                <h5 class="fw-bold mb-1">Form Edit Mahasiswa</h5>
                <p class="text-secondary small mb-4">
                    Perbarui informasi mahasiswa di bawah ini.
                </p>

                <?= form_open('dashboard/edit/' . $mahasiswa['id']); ?>

                    <div class="mb-3">
                        <label class="form-label">NIM</label>
                        <input type="text" name="nim" class="form-control"
                               value="<?= set_value('nim', $mahasiswa['nim']); ?>" required>
                        <?= form_error('nim', '<small class="text-danger">', '</small>'); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nama Mahasiswa</label>
                        <input type="text" name="nama" class="form-control"
                               value="<?= set_value('nama', $mahasiswa['nama']); ?>" required>
                        <?= form_error('nama', '<small class="text-danger">', '</small>'); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" class="form-control"
                               value="<?= set_value('jurusan', $mahasiswa['jurusan']); ?>" required>
                        <?= form_error('jurusan', '<small class="text-danger">', '</small>'); ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Semester</label>
                        <input type="number" name="semester" class="form-control"
                               min="1" max="14"
                               value="<?= set_value('semester', $mahasiswa['semester']); ?>" required>
                        <?= form_error('semester', '<small class="text-danger">', '</small>'); ?>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif"
                                <?= set_select('status', 'Aktif', $mahasiswa['status'] == 'Aktif'); ?>>
                                Aktif
                            </option>
                            <option value="Cuti"
                                <?= set_select('status', 'Cuti', $mahasiswa['status'] == 'Cuti'); ?>>
                                Cuti
                            </option>
                        </select>
                        <?= form_error('status', '<small class="text-danger">', '</small>'); ?>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>

                    <a href="<?= site_url('dashboard'); ?>" class="btn btn-secondary">
                        Batal
                    </a>

                <?= form_close(); ?>

            </div>

            <?php $this->load->view('partials/footer'); ?>

        </main>
    </div>
</div>

<?php $this->load->view('partials/scripts'); ?>

</body>
</html>