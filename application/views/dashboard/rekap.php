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

            <!-- Ringkasan -->
            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p>Total Mahasiswa</p>
                                <h3><?= $total; ?></h3>
                            </div>
                            <div class="stat-icon bg-primary-subtle text-primary">
                                <i class="bi bi-people"></i>
                            </div>
                        </div>
                        <small>Seluruh mahasiswa terdaftar</small>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="stat-card">
                        <div class="d-flex justify-content-between">
                            <div>
                                <p>Total Jurusan</p>
                                <h3><?= count($rekap_jurusan); ?></h3>
                            </div>
                            <div class="stat-icon bg-info-subtle text-info">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                        </div>
                        <small>Jurusan yang memiliki mahasiswa</small>
                    </div>
                </div>

            </div>

            <!-- Grafik -->
            <div class="row g-3 mb-4">

                <div class="col-lg-7">
                    <div class="content-card h-100">
                        <h5 class="fw-bold mb-1">Mahasiswa per Jurusan</h5>
                        <p class="text-secondary small">
                            Jumlah mahasiswa pada setiap jurusan.
                        </p>

                        <div style="height: 280px;">
                            <canvas id="jurusanChart"></canvas>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="content-card h-100">
                        <h5 class="fw-bold mb-1">Perbandingan Status</h5>
                        <p class="text-secondary small">
                            Perbandingan mahasiswa aktif dan cuti.
                        </p>

                        <div style="height: 280px;">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Tabel Rekap Jurusan -->
            <div class="content-card">

                <h5 class="fw-bold mb-1">Rincian Rekap Jurusan</h5>
                <p class="text-secondary small mb-3">
                    Jumlah mahasiswa berdasarkan masing-masing jurusan.
                </p>

                <div class="table-responsive">
                    <table class="table align-middle">

                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Jurusan</th>
                                <th>Jumlah Mahasiswa</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php if (!empty($rekap_jurusan)): ?>

                            <?php $no = 1; ?>

                            <?php foreach ($rekap_jurusan as $r): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td class="fw-semibold">
                                        <?= html_escape($r['jurusan']); ?>
                                    </td>
                                    <td>
                                        <span class="badge text-bg-primary">
                                            <?= $r['jumlah']; ?> Mahasiswa
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="3" class="text-center text-secondary py-4">
                                    Belum ada data rekap jurusan.
                                </td>
                            </tr>

                        <?php endif; ?>

                        </tbody>
                    </table>
                </div>

            </div>

            <?php $this->load->view('partials/footer'); ?>

        </main>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

// Data jurusan
const jurusanLabels = <?= json_encode(array_column($rekap_jurusan, 'jurusan')); ?>;
const jurusanData = <?= json_encode(array_map('intval', array_column($rekap_jurusan, 'jumlah'))); ?>;

// Konfigurasi warna
const warnaPink = '#C87594';
const warnaPinkSoft = '#E9B9CB';
const warnaPeach = '#F8E4DC';

// Grafik Mahasiswa per Jurusan
new Chart(document.getElementById('jurusanChart'), {
    type: 'bar',

    data: {
        labels: jurusanLabels,

        datasets: [{
            label: 'Jumlah Mahasiswa',
            data: jurusanData,

            backgroundColor: warnaPink,
            hoverBackgroundColor: '#A64D70',

            borderRadius: 10,
            borderSkipped: false,

            barPercentage: 0.65,
            categoryPercentage: 0.7
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        plugins: {
            legend: {
                labels: {
                    usePointStyle: true,
                    pointStyle: 'rectRounded',
                    color: '#806B76'
                }
            }
        },

        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#806B76'
                },
                border: {
                    display: false
                }
            },

            y: {
                beginAtZero: true,

                ticks: {
                    precision: 0,
                    color: '#96858E'
                },

                grid: {
                    color: '#F3E8ED',
                    drawBorder: false
                },

                border: {
                    display: false
                }
            }
        }
    }
});


// Grafik Perbandingan Status
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',

    data: {
        labels: ['Aktif', 'Cuti'],

        datasets: [{
            data: [
                <?= (int) $aktif; ?>,
                <?= (int) $cuti; ?>
            ],

            backgroundColor: [
                warnaPink,
                warnaPinkSoft
            ],

            hoverBackgroundColor: [
                '#A64D70',
                '#D995AE'
            ],

            borderColor: '#FFFFFF',
            borderWidth: 4,

            borderRadius: 8,
            hoverOffset: 10
        }]
    },

    options: {
        responsive: true,
        maintainAspectRatio: false,

        cutout: '68%',

        plugins: {
            legend: {
                position: 'top',

                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    padding: 20,
                    color: '#806B76'
                }
            }
        }
    }
});

</script>

<?php $this->load->view('partials/scripts'); ?>

</body>
</html>