<?php
$menu = [
    'dashboard' => [
        'icon' => 'bi-grid',
        'label' => 'Dashboard',
        'url' => 'dashboard'
    ],
    'rekap' => [
        'icon' => 'bi-clipboard-data',
        'label' => 'Rekap Mahasiswa',
        'url' => 'dashboard/rekap'
    ],
    'tambah' => [
        'icon' => 'bi-person-plus',
        'label' => 'Tambah Mahasiswa',
        'url' => 'dashboard/tambah'
    ]
];
?>

<!-- Sidebar Desktop -->
<aside class="sidebar d-none d-lg-block">
    <div class="sidebar-heading">MENU UTAMA</div>

    <?php foreach ($menu as $key => $item): ?>
        <a href="<?= site_url($item['url']); ?>"
           class="sidebar-link <?= ($active_menu == $key) ? 'active' : ''; ?>">

            <i class="bi <?= $item['icon']; ?>"></i>
            <span><?= $item['label']; ?></span>

        </a>
    <?php endforeach; ?>

    <div class="sidebar-bottom">
        <small>Dashboard Mahasiswa</small>
        <br>
        <small>Versi 1.0</small>
    </div>
</aside>

<!-- Sidebar Mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileSidebar">

    <div class="offcanvas-header">
        <h5 class="fw-bold">
            <span class="text-primary">Edu</span>Dashboard
        </h5>

        <button type="button" class="btn-close"
                data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        <div class="sidebar-heading">MENU UTAMA</div>

        <?php foreach ($menu as $key => $item): ?>
            <a href="<?= site_url($item['url']); ?>"
               class="sidebar-link <?= ($active_menu == $key) ? 'active' : ''; ?>">

                <i class="bi <?= $item['icon']; ?>"></i>
                <span><?= $item['label']; ?></span>

            </a>
        <?php endforeach; ?>
    </div>
</div>