<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top px-3">
    <div class="container-fluid">

        <!-- Tombol Sidebar Mobile -->
        <button class="btn btn-outline-primary d-lg-none me-2"
                type="button"
                data-bs-toggle="offcanvas"
                data-bs-target="#mobileSidebar"
                aria-controls="mobileSidebar">
            <i class="bi bi-list"></i>
        </button>

        <!-- Logo -->
        <a class="navbar-brand fw-bold"
           href="<?= site_url(
               $this->session->userdata('admin_logged_in')
               ? 'dashboard'
               : 'mahasiswa'
           ); ?>">
            <span class="text-primary">Lah</span>Dashboard
        </a>

        <!-- Informasi Pengguna -->
        <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3">

            <?php
            $nama_pengguna = $this->session->userdata('admin_logged_in')
                ? 'Administrator'
                : $this->session->userdata('nama');

            $nama_pengguna = $nama_pengguna ?: 'Pengguna';
            ?>

            <span class="text-secondary small">
                <?= html_escape($nama_pengguna); ?>
            </span>

            <div class="profile-circle">
                <?= strtoupper(substr($nama_pengguna, 0, 1)); ?>
            </div>

            <a href="<?= site_url(
                $this->session->userdata('admin_logged_in')
                ? 'admin_login/logout'
                : 'login/logout'
            ); ?>" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-box-arrow-right"></i>
                Logout
            </a>

        </div>

    </div>
</nav>