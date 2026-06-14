<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .card-stat { border-radius: 12px; border: 0; transition: transform 0.2s; overflow: hidden; }
    .card-stat:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    .stat-icon { position: absolute; right: -15px; bottom: -15px; font-size: 5rem; opacity: 0.15; transform: rotate(-10deg); }
    .text-ellipsis { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block; }
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="font-weight-bold text-dark m-0">Dashboard SPK SAW</h3>
        <p class="text-muted m-0"><i class="far fa-calendar-alt mr-1"></i> <?= date('d F Y') ?></p>
    </div>

    <?php if ($isRankingEmpty) : ?>
        <div class="alert alert-info shadow-sm d-flex justify-content-between align-items-center p-4 mb-4" style="border-radius: 12px; border-left: 5px solid #0dcaf0;">
            <div>
                <h5 class="font-weight-bold text-dark mb-1"><i class="fas fa-info-circle text-info mr-2"></i>Belum Ada Data Hasil Perhitungan</h5>
                <p class="m-0 text-muted">Sistem belum menemukan eksekusi perhitungan SPK menggunakan metode SAW. Silakan input penilaian dan jalankan perhitungan terlebih dahulu.</p>
            </div>
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo shadow-sm font-weight-bold px-4 py-2" style="border-radius: 8px; white-space: nowrap;">
                <i class="fas fa-rocket mr-2"></i> Hitung SAW Sekarang
            </a>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat bg-info text-white h-100 shadow-sm">
                <div class="card-body position-relative p-4">
                    <p class="mb-1 font-weight-bold opacity-75 text-uppercase small">Total Alternatif</p>
                    <h2 class="font-weight-bold mb-3 display-4"><span class="counter"><?= $jumlahMinyak ?></span></h2>
                    <a href="<?= base_url('minyak-goreng') ?>" class="text-white text-decoration-none small font-weight-bold">Lihat Data <i class="fas fa-arrow-right ml-1"></i></a>
                    <i class="fas fa-tint stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat bg-success text-white h-100 shadow-sm">
                <div class="card-body position-relative p-4">
                    <p class="mb-1 font-weight-bold opacity-75 text-uppercase small">Kriteria SPK</p>
                    <h2 class="font-weight-bold mb-3 display-4"><span class="counter"><?= $jumlahKriteria ?></span></h2>
                    <a href="<?= base_url('kriteria') ?>" class="text-white text-decoration-none small font-weight-bold">Kelola Kriteria <i class="fas fa-arrow-right ml-1"></i></a>
                    <i class="fas fa-list-ul stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat bg-warning text-dark h-100 shadow-sm">
                <div class="card-body position-relative p-4">
                    <p class="mb-1 font-weight-bold opacity-75 text-uppercase small">Minyak Goreng Terbaik</p>
                    <h3 class="font-weight-bold mb-3 mt-2 text-ellipsis" title="<?= esc($minyakTerbaik) ?>">
                        <?= esc($minyakTerbaik) ?>
                    </h3>
                    <a href="<?= base_url('ranking') ?>" class="text-dark text-decoration-none small font-weight-bold">Lihat Ranking <i class="fas fa-arrow-right ml-1"></i></a>
                    <i class="fas fa-trophy stat-icon text-dark opacity-10"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card card-stat h-100 shadow-sm text-white <?= $isBobotValid ? 'bg-indigo' : 'bg-danger' ?>" <?= $isBobotValid ? 'style="background-color: #4f46e5;"' : '' ?>>
                <div class="card-body position-relative p-4">
                    <p class="mb-1 font-weight-bold opacity-75 text-uppercase small">Validitas Bobot Kriteria</p>
                    <h3 class="font-weight-bold mb-1 mt-2"><?= number_format($totalBobot, 4) ?></h3>
                    <span class="badge bg-white <?= $isBobotValid ? 'text-indigo' : 'text-danger' ?> mb-3"><?= $isBobotValid ? 'VALID' : 'TIDAK VALID' ?></span>
                    <br>
                    <a href="<?= base_url('kriteria') ?>" class="text-white text-decoration-none small font-weight-bold">Atur Distribusi <i class="fas fa-arrow-right ml-1"></i></a>
                    <i class="fas fa-balance-scale stat-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <?php if (!$isRankingEmpty) : ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm mb-4" style="border-radius: 12px; border: 0;">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-chart-bar text-indigo mr-2"></i>Perbandingan Nilai Preferensi SAW Seluruh Alternatif</h6>
                    </div>
                    <div class="card-body">
                        <div style="height: 350px;">
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="card shadow-sm h-100" style="border-radius: 12px; border: 0;">
                    <div class="card-header bg-white py-3 border-0">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-chart-pie text-indigo mr-2"></i>Distribusi Kategori Merek Terdaftar</h6>
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div style="height: 280px; width: 100%;">
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5 mb-4">
                <div class="card shadow-sm h-100" style="border-radius: 12px; border: 0;">
                    <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-medal text-warning mr-2"></i>Top 5 Peringkat Terbaik</h6>
                        <a href="<?= base_url('ranking') ?>" class="small font-weight-bold text-indigo">Lihat Semua</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 align-middle">
                                <thead class="bg-light text-muted small">
                                    <tr>
                                        <th class="text-center pl-4 border-top-0" width="80">Rank</th>
                                        <th class="border-top-0">Alternatif</th>
                                        <th class="text-right pr-4 border-top-0">Nilai (V)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rankingTerakhir as $r) : ?>
                                        <tr>
                                            <td class="text-center pl-4 font-weight-bold">
                                                <?php if ($r['ranking'] == 1) : ?>
                                                    <span class="badge badge-warning text-dark px-2 py-1 shadow-sm" style="border-radius:50%;">1</span>
                                                <?php elseif ($r['ranking'] == 2) : ?>
                                                    <span class="badge text-dark px-2 py-1 shadow-sm" style="background-color:#cbd5e1; border-radius:50%;">2</span>
                                                <?php elseif ($r['ranking'] == 3) : ?>
                                                    <span class="badge text-white px-2 py-1 shadow-sm" style="background-color:#d97706; border-radius:50%;">3</span>
                                                <?php else : ?>
                                                    <span class="badge badge-light border text-muted px-2 py-1" style="border-radius:50%;"><?= $r['ranking'] ?></span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="font-weight-bold text-dark">
                                                <?= esc($r['nama_minyak']) ?><br>
                                                <small class="text-muted font-weight-normal"><?= esc($r['kode_minyak']) ?></small>
                                            </td>
                                            <td class="text-right pr-4 text-indigo font-weight-bold">
                                                <?= number_format($r['nilai_preferensi'], 4) ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        
        <?php if (!$isRankingEmpty) : ?>
            
            // 1. Data Horizontal Bar Chart (Ranking Keseluruhan)
            const rankLabels = <?= $rankAllLabels ?>;
            const rankValues = <?= $rankAllValues ?>;

            const ctxBar = document.getElementById('barChart').getContext('2d');
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: rankLabels,
                    datasets: [{
                        label: 'Nilai Preferensi (V)',
                        data: rankValues,
                        backgroundColor: 'rgba(79, 70, 229, 0.8)', // Indigo transparent
                        borderColor: '#4f46e5',
                        borderWidth: 1,
                        borderRadius: 4
                    }]
                },
                options: {
                    indexAxis: 'y', // Menjadikan bar horizontal
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' Skor: ' + context.parsed.x.toFixed(4);
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            min: 0,
                            max: 1, // Range SAW 0.0 - 1.0
                            grid: { color: '#e2e8f0' }
                        },
                        y: {
                            grid: { display: false },
                            ticks: { font: { weight: 'bold' } }
                        }
                    }
                }
            });

            // 2. Data Donut/Pie Chart (Distribusi Merek)
            const brandLabels = <?= $brandLabels ?>;
            const brandValues = <?= $brandValues ?>;

            const ctxPie = document.getElementById('pieChart').getContext('2d');
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: brandLabels,
                    datasets: [{
                        data: brandValues,
                        backgroundColor: [
                            '#4f46e5', // Indigo
                            '#10b981', // Emerald
                            '#f59e0b', // Amber
                            '#e11d48', // Rose
                            '#06b6d4', // Cyan
                            '#8b5cf6', // Violet
                            '#f97316', // Orange
                            '#14b8a6'  // Teal
                        ],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '60%', // Style Donut
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                usePointStyle: true,
                                padding: 20,
                                font: { family: "'Helvetica Neue', 'Helvetica', 'Arial', sans-serif" }
                            }
                        }
                    }
                }
            });
            
        <?php endif; ?>

        // Simple Counter Animation
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            counter.innerText = '0';
            const updateCounter = () => {
                const target = +counter.getAttribute('data-target') || <?= $jumlahMinyak ?>; // Fallback
                const c = +counter.innerText;
                const increment = target / 20;

                if (c < target) {
                    counter.innerText = `${Math.ceil(c + increment)}`;
                    setTimeout(updateCounter, 30);
                } else {
                    counter.innerText = target;
                }
            };
            // Set dynamic target
            if(counter.innerText === '0'){
                if(counter.closest('.bg-info')) counter.setAttribute('data-target', <?= $jumlahMinyak ?>);
                if(counter.closest('.bg-success')) counter.setAttribute('data-target', <?= $jumlahKriteria ?>);
                updateCounter();
            }
        });

    });
</script>

<?= $this->endSection() ?>