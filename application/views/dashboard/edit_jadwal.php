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

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Edit Jadwal Kuliah</h3>
            <p class="text-muted mb-0">Perbarui informasi jadwal perkuliahan.</p>
        </div>
        <a href="<?= site_url('dashboard/jadwal'); ?>" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= $this->session->flashdata('error'); ?>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="<?= site_url('dashboard/update_jadwal/' . $jadwal['id']); ?>" method="post">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Mata Kuliah</label>
                    <select name="mata_kuliah_id" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <?php foreach ($mata_kuliah as $mk): ?>
                            <option value="<?= $mk['id']; ?>"
                                <?= $jadwal['mata_kuliah_id'] == $mk['id'] ? 'selected' : ''; ?>>
                                <?= html_escape($mk['kode_mk'] . ' - ' . $mk['nama_mk']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Hari</label>
                    <select name="hari" class="form-select" required>
                        <option value="">-- Pilih Hari --</option>
                        <?php
                        $hari_list = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
                        foreach ($hari_list as $hari):
                        ?>
                            <option value="<?= $hari; ?>"
                                <?= $jadwal['hari'] == $hari ? 'selected' : ''; ?>>
                                <?= $hari; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jam Mulai</label>
                        <input type="time" name="jam_mulai" class="form-control"
                            value="<?= html_escape($jadwal['jam_mulai']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Jam Selesai</label>
                        <input type="time" name="jam_selesai" class="form-control"
                            value="<?= html_escape($jadwal['jam_selesai']); ?>" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Ruangan</label>
                    <input type="text" name="ruangan" class="form-control"
                        value="<?= html_escape($jadwal['ruangan']); ?>"
                        placeholder="Contoh: Lab Komputer 1" required>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                    <a href="<?= site_url('dashboard/jadwal'); ?>" class="btn btn-light">
                        Batal
                    </a>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>