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
           href="<?= site_url('dashboard'); ?>">
            <span class="text-primary">Lah</span>Dashboard
        </a>

        <!-- Informasi Administrator -->
        <div class="ms-auto d-flex align-items-center gap-2 gap-sm-3">

            <span class="text-secondary small d-none d-sm-inline">
                Administrator
            </span>

            <div class="profile-circle">A</div>

        </div>

    </div>
</nav>