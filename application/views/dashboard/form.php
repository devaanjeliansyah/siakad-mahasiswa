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

                    <h5 class="fw-bold mb-4">
                        Form Tambah Mahasiswa
                    </h5>

                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <?= form_open('dashboard/tambah'); ?>

                        <div class="mb-3">
                            <label class="form-label">NIM</label>
                            <input
                                type="text"
                                name="nim"
                                class="form-control"
                                placeholder="Masukkan NIM"
                                value="<?= set_value('nim'); ?>"
                                required
                            >
                            <?= form_error('nim', '<small class="text-danger">', '</small>'); ?>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password Mahasiswa</label>
                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                placeholder="Masukkan password mahasiswa"
                                required
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Mahasiswa</label>
                            <input
                                type="text"
                                name="nama"
                                class="form-control"
                                placeholder="Masukkan nama mahasiswa"
                                value="<?= set_value('nama'); ?>"
                                required
                            >
                            <?= form_error('nama', '<small class="text-danger">', '</small>'); ?>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jurusan</label>
                            <input
                                type="text"
                                name="jurusan"
                                class="form-control"
                                placeholder="Masukkan jurusan mahasiswa"
                                value="<?= set_value('jurusan'); ?>"
                                required
                            >
                            <?= form_error('jurusan', '<small class="text-danger">', '</small>'); ?>
                        </div>

                        <div class="mb-4">
                            <label class="form-label">Status Mahasiswa</label>
                            <select name="status" class="form-select" required>
                                <option value="">-- Pilih Status --</option>
                                <option value="Aktif" <?= set_select('status', 'Aktif'); ?>>Aktif</option>
                                <option value="Cuti" <?= set_select('status', 'Cuti'); ?>>Cuti</option>
                            </select>
                            <?= form_error('status', '<small class="text-danger">', '</small>'); ?>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i>
                                Simpan Data
                            </button>

                            <a href="<?= site_url('dashboard'); ?>"
                               class="btn btn-outline-secondary">
                                Kembali
                            </a>
                        </div>

                    <?= form_close(); ?>

                </div>

                <?php $this->load->view('partials/footer'); ?>

            </main>
        </div>
    </div>

    <?php $this->load->view('partials/scripts'); ?>

</body>
</html>