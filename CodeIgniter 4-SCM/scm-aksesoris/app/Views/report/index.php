<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .premium-card {
        background: #ffffff;
        border: none;
        border-radius: 28px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .card-header-premium {
        background: #fff;
        border-bottom: 1px solid #f0f2f5;
        padding: 1.2rem 1.8rem;
    }
    .btn-sm-premium {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 40px;
        padding: 0.3rem 1rem;
        font-size: 0.7rem;
        font-weight: 500;
        color: #475569;
        transition: 0.2s;
    }
    .btn-sm-premium:hover {
        background: #e2e8f0;
    }
    .badge-premium-critical {
        background: #fee2e2;
        color: #b91c1c;
        padding: 4px 10px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.7rem;
    }
    .table-premium thead {
        background: #f8fafd;
        border-bottom: 1px solid #eef2f8;
    }
    .table-premium th {
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #334155;
        padding: 0.8rem;
    }
    .table-premium td {
        padding: 0.8rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
</style>

<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold" style="color: #0f172a;">Laporan & Analitik</h4>
        <p class="text-muted">Ringkasan performa inventori dan penjualan Aksesoris.</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-12">
        <div class="premium-card">
            <div class="card-header-premium">
                <h6 class="fw-bold mb-0"><i class="fas fa-chart-line me-2" style="color: #d4af37;"></i> Tren Penjualan (7 Hari Terakhir)</h6>
            </div>
            <div class="card-body p-4">
                <canvas id="salesChart" style="min-height: 280px; height: 280px; max-width: 100%;"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <div class="premium-card h-100">
            <div class="card-header-premium d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0" style="color: #dc2626;"><i class="fas fa-exclamation-triangle me-2"></i> Stok Kritis</h6>
                <a href="<?= base_url('reports/stock-alert') ?>" class="btn btn-sm-premium">Detail <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr><th>Produk</th><th class="text-center">Stok</th><th class="text-center">Batas</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($stockAlerts as $alert) : ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($alert['nama_produk']) ?></td>
                                    <td class="text-center"><span class="badge-premium-critical"><?= $alert['stok'] ?></span></td>
                                    <td class="text-center text-muted"><?= $alert['min_stok'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($stockAlerts)) : ?>
                                <tr><td colspan="3" class="text-center py-4 text-muted"><i class="fas fa-check-circle text-success me-1"></i> Semua stok aman.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-4">
        <div class="premium-card h-100">
            <div class="card-header-premium d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0" style="color: #10b981;"><i class="fas fa-star me-2"></i> Produk Terlaris</h6>
                <a href="<?= base_url('reports/top-products') ?>" class="btn btn-sm-premium">Detail <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr><th>Produk</th><th class="text-center">Terjual</th><th class="text-end">Nominal</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $top) : ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($top['nama_produk']) ?></td>
                                    <td class="text-center fw-bold"><?= $top['total_terjual'] ?></td>
                                    <td class="text-end">Rp <?= number_format($top['total_nominal'], 0, ',', '.') ?></td>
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
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chartLabels) ?>,
            datasets: [{
                label: 'Total Qty Terjual',
                data: <?= json_encode($chartData) ?>,
                backgroundColor: 'rgba(212, 175, 55, 0.2)',
                borderColor: '#d4af37',
                borderWidth: 2,
                borderRadius: 8,
                barPercentage: 0.6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } },
            plugins: { legend: { display: false } }
        }
    });
</script>
<?= $this->endSection() ?>