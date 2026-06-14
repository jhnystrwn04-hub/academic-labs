<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row mb-4">
    <div class="col-12">
        <h4 class="fw-bold">Dashboard</h4>
        <p class="text-muted">Selamat datang kembali! Berikut ringkasan operasional SCM Aksesoris hari ini.</p>
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm border-start border-primary border-5 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Total Produk</div>
                        <div class="h3 fw-bold mb-0"><?= $totalProduk ?></div>
                    </div>
                    <div class="text-primary opacity-25">
                        <i class="fas fa-box fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm border-start border-danger border-5 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Stok Rendah</div>
                        <div class="h3 fw-bold mb-0 text-danger"><?= $stokRendah ?></div>
                    </div>
                    <div class="text-danger opacity-25">
                        <i class="fas fa-exclamation-triangle fa-3x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-white border-0 py-1 text-center">
                <a href="<?= base_url('reports/stock-alert') ?>" class="text-danger small text-decoration-none fw-bold">Cek Stok Produk <i class="fas fa-arrow-right ms-1"></i></a>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm border-start border-success border-5 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Penjualan Hari Ini</div>
                        <div class="h3 fw-bold mb-0">Rp <?= number_format($nominalSales, 0, ',', '.') ?></div>
                    </div>
                    <div class="text-success opacity-25">
                        <i class="fas fa-money-bill-wave fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm border-start border-warning border-5 h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-muted small text-uppercase fw-bold">Pembelian Hari Ini</div>
                        <div class="h3 fw-bold mb-0"><?= $countPurchases ?> PO</div>
                    </div>
                    <div class="text-warning opacity-25">
                        <i class="fas fa-file-invoice fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h5 class="fw-bold mb-3">Aktivitas Terakhir</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th class="text-center">Tipe</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recentActivities as $act) : ?>
                        <tr>
                            <td class="small"><?= date('H:i', strtotime($act['created_at'])) ?></td>
                            <td><?= $act['nama_produk'] ?> (<?= $act['qty'] ?>)</td>
                            <td class="text-center">
                                <span class="badge <?= $act['tipe'] == 'IN' ? 'bg-success' : ($act['tipe'] == 'OUT' ? 'bg-danger' : 'bg-primary') ?>">
                                    <?= $act['tipe'] ?>
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($recentActivities)): ?>
                            <tr><td colspan="3" class="text-center py-3 text-muted">Belum ada pergerakan stok.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-4 h-100 bg-primary text-white">
            <h5 class="fw-bold mb-3">Saran Pengadaan</h5>
            <p class="small">Jika jumlah <strong class="text-warning">Stok Rendah</strong> meningkat, segera hubungi supplier untuk pengadaan barang baru agar rantai pasokan tidak terputus.</p>
            <hr class="opacity-25">
            <div class="mt-auto">
                <p class="small mb-0">Status Sistem: <span class="badge bg-light text-primary">Normal</span></p>
                <p class="small mb-0 opacity-75">Update: <?= date('d M Y, H:i') ?></p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>