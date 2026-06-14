<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .premium-card {
        background: #fff;
        border-radius: 28px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .filter-card {
        padding: 1.2rem 1.8rem;
        background: #fff;
        border-bottom: 1px solid #f0f2f5;
    }
    .form-control-premium, .form-select-premium {
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.6rem 1rem;
    }
    .form-control-premium:focus, .form-select-premium:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212,175,55,0.2);
    }
    .btn-premium-primary {
        background: linear-gradient(95deg, #0f172a, #1e293b);
        border-radius: 40px;
        padding: 0.6rem;
        font-weight: 500;
        color: white;
        transition: 0.2s;
    }
    .revenue-card {
        background: linear-gradient(145deg, #f8fafc, #ffffff);
        border-radius: 28px;
        padding: 2rem;
        text-align: center;
        margin-bottom: 1.5rem;
    }
    .profit-card {
        background: #f0fdf4;
        border-radius: 28px;
        padding: 1.5rem;
        border-left: 6px solid #10b981;
    }
    .loss-card {
        background: #fef2f2;
        border-radius: 28px;
        padding: 1.5rem;
        border-left: 6px solid #dc2626;
    }
</style>

<div class="row">
    <div class="col-12">
        <!-- Filter Card -->
        <div class="premium-card mb-4">
            <div class="filter-card">
                <form action="<?= base_url('reports/revenue') ?>" method="get" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Pilih Bulan</label>
                        <select name="bulan" class="form-select form-select-premium">
                            <?php for ($m = 1; $m <= 12; $m++) : ?>
                                <option value="<?= sprintf('%02d', $m) ?>" <?= $bulan == sprintf('%02d', $m) ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0,0,0,$m,1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-semibold">Pilih Tahun</label>
                        <select name="tahun" class="form-select form-select-premium">
                            <?php for ($y = date('Y') - 2; $y <= date('Y'); $y++) : ?>
                                <option value="<?= $y ?>" <?= $tahun == $y ? 'selected' : '' ?>><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-premium-primary w-100">
                            <i class="fas fa-chart-simple me-1"></i> Tampilkan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Laporan Keuangan -->
        <div class="premium-card">
            <div class="card-header-premium text-center">
                <h5 class="fw-bold mb-0">Laporan Keuangan: <?= date('F', mktime(0,0,0,$bulan,1)) ?> <?= $tahun ?></h5>
            </div>
            <div class="card-body p-5">
                <div class="row text-center mb-5">
                    <div class="col-md-6 border-end">
                        <p class="text-muted text-uppercase small fw-semibold mb-1">Total Pendapatan (Penjualan)</p>
                        <h2 class="text-success fw-bold">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h2>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted text-uppercase small fw-semibold mb-1">Total Pengeluaran (Pembelian)</p>
                        <h2 class="text-danger fw-bold">Rp <?= number_format($totalPengeluaran, 0, ',', '.') ?></h2>
                    </div>
                </div>

                <div class="<?= $labaKotor >= 0 ? 'profit-card' : 'loss-card' ?>">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <h5 class="mb-0 fw-bold"><?= $labaKotor >= 0 ? 'Laba Kotor' : 'Rugi Kotor' ?></h5>
                            <small class="text-muted">Pendapatan - Pengeluaran</small>
                        </div>
                        <h1 class="mb-0 fw-bold <?= $labaKotor >= 0 ? 'text-success' : 'text-danger' ?>">
                            Rp <?= number_format($labaKotor, 0, ',', '.') ?>
                        </h1>
                    </div>
                </div>

                <div class="mt-5 text-muted small text-center">
                    <i class="fas fa-info-circle"></i> Laporan berdasarkan transaksi dengan status 'Selesai' (Penjualan) & 'Diterima' (Pembelian).
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>