<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Dashboard</h2>
        <p class="text-muted">Selamat datang, <strong><?= esc($user_login) ?></strong>!</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-xl-3 col-sm-6 mb-3">
        <a href="<?= base_url('/toko_sembako') ?>" class="text-decoration-none">
            <div class="card text-white bg-info h-100 shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-2">Jumlah Toko Sembako</h6>
                        <h2 class="mb-0 fw-bold counter-anim"><?= $jumlahToko ?></h2>
                    </div>
                    <i class="fa-solid fa-store fa-3x opacity-50"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6 mb-3">
        <a href="<?= base_url('/kriteria') ?>" class="text-decoration-none">
            <div class="card text-white bg-success h-100 shadow-sm border-0">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-2">Jumlah Kriteria</h6>
                        <h2 class="mb-0 fw-bold"><?= $jumlahKriteria ?></h2>
                    </div>
                    <i class="fa-solid fa-list-check fa-3x opacity-50"></i>
                </div>
            </div>
        </a>
    </div>

    <div class="col-xl-3 col-sm-6 mb-3">
        <div class="card text-white bg-warning h-100 shadow-sm border-0">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="overflow-hidden">
                    <h6 class="text-uppercase mb-2">Toko Terbaik</h6>
                    <h3 class="mb-0 fw-bold text-truncate" title="<?= esc($tokoTerbaik) ?>"><?= esc($tokoTerbaik) ?></h3>
                </div>
                <i class="fa-solid fa-trophy fa-3x opacity-50 ms-2"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-sm-6 mb-3">
        <div class="card text-white <?= $isBobotValid ? 'bg-indigo' : 'bg-danger' ?> h-100 shadow-sm border-0" style="<?= $isBobotValid ? 'background-color: #4f46e5;' : '' ?>">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-uppercase mb-2">Validitas Bobot</h6>
                    <h3 class="mb-0 fw-bold"><?= $isBobotValid ? 'Valid' : 'Tidak Valid' ?></h3>
                    <small>Total: <?= number_format($totalBobot, 4) ?></small>
                </div>
                <i class="fa-solid <?= $isBobotValid ? 'fa-check-circle' : 'fa-triangle-exclamation' ?> fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<?php if ($isRankingEmpty): ?>
<div class="alert alert-info shadow-sm border-0 d-flex justify-content-between align-items-center" role="alert">
    <div>
        <i class="fa-solid fa-circle-info me-2"></i> Belum ada data perhitungan. Silakan lakukan perhitungan MOORA terlebih dahulu.
    </div>
    <a href="<?= base_url('/perhitungan') ?>" class="btn btn-primary btn-sm">Hitung MOORA Sekarang</a>
</div>
<?php else: ?>

<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="fa-solid fa-chart-bar me-2"></i> Perbandingan Nilai Preferensi MOORA
                </h6>
            </div>
            <div class="card-body">
                <div style="height: 300px;">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-8 mb-3 mb-md-0">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="fa-solid fa-chart-pie me-2"></i> Distribusi Kategori Toko Sembako
                </h6>
            </div>
            <div class="card-body d-flex justify-content-center align-items-center">
                <div style="height: 300px; width: 100%;">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white border-0 pt-4 pb-0">
                <h6 class="mb-0 fw-bold text-primary">
                    <i class="fa-solid fa-ranking-star me-2"></i> Top 5 Ranking MOORA
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-borderless align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Rank</th>
                                <th>Nama Toko</th>
                                <th class="text-end pe-4">Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($rankingTerakhir as $index => $rank): ?>
                                <tr>
                                    <td class="ps-4">
                                        <?php if ($index == 0): ?>
                                            <span class="badge rounded-circle text-dark" style="background-color: #ffd700; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;">1</span>
                                        <?php elseif ($index == 1): ?>
                                            <span class="badge rounded-circle text-dark" style="background-color: #c0c0c0; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;">2</span>
                                        <?php elseif ($index == 2): ?>
                                            <span class="badge rounded-circle text-dark" style="background-color: #cd7f32; width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;">3</span>
                                        <?php else: ?>
                                            <span class="badge rounded-circle bg-light text-dark" style="width: 28px; height: 28px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;"><?= $index + 1 ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-semibold text-truncate" style="max-width: 150px;" title="<?= esc($rank['nama_toko']) ?>">
                                        <?= esc($rank['nama_toko']) ?>
                                    </td>
                                    <td class="text-end pe-4 fw-bold text-primary">
                                        <?= number_format($rank['nilai_preferensi'], 4) ?>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    // Animasi counter
    const counters = document.querySelectorAll('.counter-anim');
    counters.forEach(counter => {
        const target = +counter.innerText;
        const duration = 1000; // ms
        const increment = target / (duration / 16); // 60fps
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.innerText = Math.ceil(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target;
            }
        };
        updateCounter();
    });

    // Data dari Controller
    const rankLabels = JSON.parse('<?= $rankAllLabels ?>');
    const rankValues = JSON.parse('<?= $rankAllValues ?>');
    
    const brandLabels = JSON.parse('<?= $brandLabels ?>');
    const brandValues = JSON.parse('<?= $brandValues ?>');

    // Gradient warna untuk Bar Chart
    let ctxBar = document.getElementById('barChart');
    if (ctxBar) {
        ctxBar = ctxBar.getContext('2d');
        let gradientIndigo = ctxBar.createLinearGradient(0, 0, 500, 0);
        gradientIndigo.addColorStop(0, 'rgba(79, 70, 229, 0.8)'); // Indigo
        gradientIndigo.addColorStop(1, 'rgba(129, 140, 248, 0.8)'); // Lighter Indigo

        // Chart Bar Horizontal
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: rankLabels,
                datasets: [{
                    label: 'Nilai Preferensi (V)',
                    data: rankValues,
                    backgroundColor: gradientIndigo,
                    borderRadius: 4,
                    borderWidth: 0
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Nilai: ' + context.parsed.x.toFixed(4);
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        grid: { borderDash: [2, 4] }
                    },
                    y: {
                        grid: { display: false }
                    }
                }
            }
        });
    }

    // Chart Pie / Doughnut
    let ctxPie = document.getElementById('pieChart');
    if (ctxPie) {
        ctxPie = ctxPie.getContext('2d');
        new Chart(ctxPie, {
            type: 'doughnut',
            data: {
                labels: brandLabels,
                datasets: [{
                    data: brandValues,
                    backgroundColor: [
                        '#4f46e5', // indigo
                        '#10b981', // emerald
                        '#f59e0b', // amber
                        '#e11d48', // rose
                        '#06b6d4', // cyan
                        '#8b5cf6', // violet
                        '#f97316'  // orange
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true,
                        }
                    }
                },
                cutout: '65%'
            }
        });
    }
});
</script>

<?php endif; ?>
