<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dashboard Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg px-3 sticky-top">
    <div class="container-fluid">

        <button class="btn btn-outline-primary d-lg-none me-2"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#studentSidebar">
            <i class="bi bi-list"></i>
        </button>

        <a class="navbar-brand fw-bold" href="<?= site_url('mahasiswa'); ?>">
            <span class="text-primary">Lah</span>Dashboard
        </a>

        <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3">

            <span class="text-secondary small">
                <?= html_escape($mahasiswa['nama']); ?>
            </span>

            <div class="profile-circle">
                <?= strtoupper(substr($mahasiswa['nama'], 0, 1)); ?>
            </div>

            <a href="<?= site_url('login/logout'); ?>"
               class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

        </div>
    </div>
</nav>

<!-- SIDEBAR MOBILE -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="studentSidebar">

    <div class="offcanvas-header">
        <h5 class="fw-bold">Menu Mahasiswa</h5>

        <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body p-0">

        <div class="sidebar">

            <p class="sidebar-heading">MENU UTAMA</p>

            <a href="<?= site_url('mahasiswa'); ?>" class="sidebar-link active">
                <i class="bi bi-grid"></i>
                Dashboard
            </a>

            <a href="<?= site_url('mahasiswa/krs'); ?>" class="sidebar-link">
                <i class="bi bi-journal-check"></i>
                Kartu Rencana Studi
            </a>

            <a href="<?= site_url('mahasiswa/riwayat_krs'); ?>" class="sidebar-link">
                <i class="bi bi-clock-history"></i>
                Riwayat KRS
            </a>

            <a href="<?= site_url('mahasiswa/nilai'); ?>" class="sidebar-link">
                <i class="bi bi-award"></i>
                Nilai Akademik
            </a>

            <a href="<?= site_url('mahasiswa/jadwal'); ?>" class="sidebar-link">
                <i class="bi bi-calendar-week"></i>
                Jadwal Kuliah
            </a>

        </div>
    </div>
</div>

<!-- MAIN LAYOUT -->
<div class="d-flex">

    <!-- SIDEBAR DESKTOP -->
    <aside class="sidebar d-none d-lg-block">

        <p class="sidebar-heading">MENU UTAMA</p>

        <a href="<?= site_url('mahasiswa'); ?>" class="sidebar-link active">
            <i class="bi bi-grid"></i>
            Dashboard
        </a>

        <a href="<?= site_url('mahasiswa/krs'); ?>" class="sidebar-link">
            <i class="bi bi-journal-check"></i>
            Kartu Rencana Studi
        </a>

        <a href="<?= site_url('mahasiswa/riwayat_krs'); ?>" class="sidebar-link">
            <i class="bi bi-clock-history"></i>
            Riwayat KRS
        </a>

        <a href="<?= site_url('mahasiswa/nilai'); ?>" class="sidebar-link">
            <i class="bi bi-award"></i>
            Nilai Akademik
        </a>

        <a href="<?= site_url('mahasiswa/jadwal'); ?>" class="sidebar-link">
            <i class="bi bi-calendar-week"></i>
            Jadwal Kuliah
        </a>

        <div class="sidebar-bottom">
            Sistem Informasi Akademik
            <br>
            Versi 1.0
        </div>

    </aside>

    <!-- KONTEN -->
    <main class="main-content flex-grow-1">

        <div class="page-header">
            <h4 class="fw-bold mb-1">Dashboard Mahasiswa</h4>
        </div>

        <div class="content-card">

            <h5 class="fw-bold mb-2">
                Halo, <?= html_escape($mahasiswa['nama']); ?>!
            </h5>

            <p class="mb-0">
                Selamat datang kembali. Berikut informasi akademik Anda.
            </p>

        </div>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="stat-card">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p>NIM</p>

                            <h3><?= html_escape($mahasiswa['nim']); ?></h3>

                            <small>Nomor Induk Mahasiswa</small>
                        </div>

                        <div class="stat-icon bg-primary-subtle">
                            <i class="bi bi-person-badge"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p>Jurusan</p>

                            <h3 class="fs-5">
                                <?= html_escape($mahasiswa['jurusan']); ?>
                            </h3>

                            <small>Program studi</small>
                        </div>

                        <div class="stat-icon bg-warning-subtle">
                            <i class="bi bi-mortarboard"></i>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stat-card">

                    <div class="d-flex justify-content-between align-items-center">

                        <div>
                            <p>Status Akademik</p>

                            <h3 class="fs-4">
                                <?= html_escape($mahasiswa['status']); ?>
                            </h3>

                            <small>Status mahasiswa</small>
                        </div>

                        <div class="stat-icon bg-success-subtle">
                            <i class="bi bi-check-circle"></i>
                        </div>

                    </div>
                </div>
            </div>

        </div>

        <footer class="text-center">
            ©️ <?= date('Y'); ?> Sistem Informasi Akademik
        </footer>

    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>