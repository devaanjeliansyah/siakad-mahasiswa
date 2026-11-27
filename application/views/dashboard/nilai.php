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

                <p class="text-secondary small mb-4">
                    Pilih semester dan mahasiswa untuk mengelola nilai mata kuliah.
                </p>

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

                <!-- Pilih Semester -->
                <form action="<?= site_url('dashboard/nilai'); ?>" method="get">

                    <div class="row g-3 align-items-end">

                        <div class="col-md-5">
                            <label class="form-label fw-semibold">
                                Pilih Semester
                            </label>

                            <select name="semester" class="form-select" required>
                                <option value="">Pilih Semester</option>

                                <?php foreach ($semester_list as $item): ?>
                                    <option value="<?= (int) $item['semester']; ?>"
                                        <?= ((string) $semester === (string) $item['semester']) ? 'selected' : ''; ?>>
                                        Semester <?= (int) $item['semester']; ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="col-md-3">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search me-1"></i>
                                Tampilkan Mahasiswa
                            </button>
                        </div>

                    </div>
                </form>

                <?php if ($semester !== NULL && ctype_digit((string) $semester)): ?>

                    <hr class="my-4">

                    <!-- Pilih Mahasiswa -->
                    <form action="<?= site_url('dashboard/nilai'); ?>" method="get">

                        <input type="hidden" name="semester"
                               value="<?= (int) $semester; ?>">

                        <div class="row g-3 align-items-end">

                            <div class="col-md-5">
                                <label class="form-label fw-semibold">
                                    Pilih Mahasiswa
                                </label>

                                <select name="mahasiswa_id" class="form-select" required>

                                    <option value="">Pilih Mahasiswa</option>

                                    <?php foreach ($mahasiswa_list as $mhs): ?>
                                        <option value="<?= (int) $mhs['id']; ?>"
                                            <?= ((string) $mahasiswa_id === (string) $mhs['id']) ? 'selected' : ''; ?>>

                                            <?= html_escape($mhs['nama']); ?>
                                            (<?= html_escape($mhs['nim']); ?>)

                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-person-check me-1"></i>
                                    Tampilkan Mata Kuliah
                                </button>
                            </div>

                        </div>

                    </form>

                <?php endif; ?>

                <hr class="my-4">

                <!-- Input Semua Nilai -->
                <?php if (!empty($mahasiswa_id) && !empty($detail_nilai)): ?>

                    <h5 class="fw-bold mb-3">
                        <i class="bi bi-journal-bookmark me-2"></i>
                        Daftar Mata Kuliah
                    </h5>

                    <form action="<?= site_url('dashboard/simpan_nilai'); ?>" method="post">

                        <input type="hidden" name="semester"
                               value="<?= (int) $semester; ?>">

                        <input type="hidden" name="mahasiswa_id"
                               value="<?= (int) $mahasiswa_id; ?>">

                        <div class="table-responsive">

                            <table class="table table-hover align-middle">

                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>Kode MK</th>
                                        <th>Mata Kuliah</th>
                                        <th>SKS</th>
                                        <th>Nilai Angka</th>
                                        <th>Nilai Huruf</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach ($detail_nilai as $index => $item): ?>

                                        <tr>
                                            <td><?= $index + 1; ?></td>

                                            <td><?= html_escape($item['kode_mk']); ?></td>

                                            <td><?= html_escape($item['nama_mk']); ?></td>

                                            <td><?= (int) $item['sks']; ?></td>

                                            <td>
                                                <input type="number"
                                                       name="nilai_angka[<?= (int) $item['krs_detail_id']; ?>]"
                                                       class="form-control form-control-sm"
                                                       style="min-width: 100px;"
                                                       min="0"
                                                       max="100"
                                                       step="0.01"
                                                       value="<?= html_escape($item['nilai_angka'] ?? ''); ?>"
                                                       placeholder="0-100"
                                                       required>
                                            </td>

                                            <td>
                                                <select name="nilai_huruf[<?= (int) $item['krs_detail_id']; ?>]"
                                                        class="form-select form-select-sm"
                                                        style="min-width: 85px;"
                                                        required>

                                                    <option value="">Pilih</option>

                                                    <?php foreach (['A', 'B', 'C', 'D', 'E'] as $huruf): ?>
                                                        <option value="<?= $huruf; ?>"
                                                            <?= (($item['nilai_huruf'] ?? '') == $huruf) ? 'selected' : ''; ?>>
                                                            <?= $huruf; ?>
                                                        </option>
                                                    <?php endforeach; ?>

                                                </select>
                                            </td>

                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>

                            </table>

                        </div>

                        <div class="d-flex justify-content-end mt-3">

                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-2"></i>
                                Simpan Semua Nilai
                            </button>

                        </div>

                    </form>

                <?php elseif (!empty($mahasiswa_id)): ?>

                    <div class="text-center py-4">
                        <i class="bi bi-journal-x fs-1 text-secondary"></i>
                        <p class="text-secondary mt-2">
                            Mahasiswa ini belum memiliki mata kuliah pada semester tersebut.
                        </p>
                    </div>

                <?php else: ?>

                    <div class="text-center py-4">
                        <i class="bi bi-person-lines-fill fs-1 text-secondary"></i>
                        <p class="text-secondary mt-2">
                            Pilih semester dan mahasiswa terlebih dahulu.
                        </p>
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