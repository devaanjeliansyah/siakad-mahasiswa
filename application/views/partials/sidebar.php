<?php
$is_admin = $this->session->userdata('admin_logged_in');

if ($is_admin) {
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
        ],
        'mata_kuliah' => [
            'icon' => 'bi-book',
            'label' => 'Manajemen Mata Kuliah',
            'url' => 'mata_kuliah'
        ],
        'nilai' => [
            'icon' => 'bi-award',
            'label' => 'Pengelolaan Nilai',
            'url' => 'dashboard/nilai'
        ],
        'jadwal' => [
            'icon' => 'bi-calendar-week',
            'label' => 'Manajemen Jadwal',
            'url' => 'dashboard/jadwal'
        ],
        'pengajuan_krs' => [
    'icon' => 'bi-journal-check',
    'label' => 'Pengajuan KRS',
    'url' => 'dashboard/pengajuan_krs'
],
    ];
} else {
    $menu = [
        'dashboard' => [
            'icon' => 'bi-grid',
            'label' => 'Dashboard',
            'url' => 'mahasiswa'
        ],
        'krs' => [
            'icon' => 'bi-journal-check',
            'label' => 'Kartu Rencana Studi',
            'url' => 'mahasiswa/krs'
        ],
        'riwayat_krs' => [
            'icon' => 'bi-clock-history',
            'label' => 'Riwayat KRS',
            'url' => 'mahasiswa/riwayat_krs'
        ],
        'nilai' => [
            'icon' => 'bi-award',
            'label' => 'Nilai Akademik',
            'url' => 'mahasiswa/nilai'
        ],
        'jadwal' => [
            'icon' => 'bi-calendar-week',
            'label' => 'Jadwal Kuliah',
            'url' => 'mahasiswa/jadwal'
        ],
        
    ];
}
?>

<!-- Sidebar Desktop -->
<aside class="sidebar d-none d-lg-block">

    <div class="sidebar-heading">MENU UTAMA</div>

    <?php foreach ($menu as $key => $item): ?>
        <a href="<?= site_url($item['url']); ?>"
           class="sidebar-link <?= (isset($active_menu) && $active_menu == $key) ? 'active' : ''; ?>">

            <i class="bi <?= $item['icon']; ?>"></i>
            <span><?= $item['label']; ?></span>

        </a>
    <?php endforeach; ?>

    <div class="sidebar-bottom">
        <small>
            <?= $is_admin ? 'Dashboard Administrator' : 'Dashboard Mahasiswa'; ?>
        </small>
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
               class="sidebar-link <?= (isset($active_menu) && $active_menu == $key) ? 'active' : ''; ?>">

                <i class="bi <?= $item['icon']; ?>"></i>
                <span><?= $item['label']; ?></span>

            </a>
        <?php endforeach; ?>

    </div>
</div>