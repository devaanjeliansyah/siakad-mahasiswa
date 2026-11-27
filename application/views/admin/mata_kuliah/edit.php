<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= $title; ?></title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

    <?php $this->load->view('partials/navbar'); ?>

    <div class="container-fluid">
        <div class="row">

            <?php $this->load->view('partials/sidebar'); ?>

            <main class="main-content col">

                <?php $this->load->view('partials/header'); ?>

                <div class="d-flex justify-content-end mb-3">
                    <a href="<?= site_url('mata_kuliah'); ?>"
                       class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <div class="content-card">

                    <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

                    <form action="<?= site_url('mata_kuliah/update/' . $mata_kuliah['id']); ?>"
                          method="post">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Kode Mata Kuliah</label>
                                <input type="text" name="kode_mk"
                                       class="form-control"
                                       value="<?= set_value('kode_mk', $mata_kuliah['kode_mk']); ?>"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Mata Kuliah</label>
                                <input type="text" name="nama_mk"
                                       class="form-control"
                                       value="<?= set_value('nama_mk', $mata_kuliah['nama_mk']); ?>"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Program Studi</label>
                                <input type="text" name="prodi"
                                       class="form-control"
                                       value="<?= set_value('prodi', $mata_kuliah['prodi']); ?>"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jumlah SKS</label>
                                <input type="number" name="sks"
                                       class="form-control" min="1"
                                       value="<?= set_value('sks', $mata_kuliah['sks']); ?>"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Semester</label>
                                <input type="number" name="semester"
                                       class="form-control" min="1"
                                       value="<?= set_value('semester', $mata_kuliah['semester']); ?>"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Dosen</label>
                                <input type="text" name="dosen"
                                       class="form-control"
                                       value="<?= set_value('dosen', $mata_kuliah['dosen']); ?>"
                                       required>
                            </div>

                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">

                            <a href="<?= site_url('mata_kuliah'); ?>"
                               class="btn btn-light">
                                Batal
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Simpan Perubahan
                            </button>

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