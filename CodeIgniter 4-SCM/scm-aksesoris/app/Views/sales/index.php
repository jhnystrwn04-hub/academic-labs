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
    .btn-premium-primary {
        background: linear-gradient(95deg, #0f172a, #1e293b);
        border: none;
        padding: 0.5rem 1.2rem;
        border-radius: 40px;
        font-weight: 500;
        font-size: 0.8rem;
        transition: 0.2s;
        color: white;
    }
    .btn-premium-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 15px -8px rgba(0,0,0,0.2);
        color: white;
    }
    .btn-outline-info-premium {
        border-radius: 40px;
        padding: 0.3rem 1rem;
        font-size: 0.7rem;
        border: 1px solid #3b82f6;
        background: #eff6ff;
        color: #1e40af;
        transition: 0.2s;
    }
    .btn-outline-info-premium:hover {
        background: #3b82f6;
        color: white;
    }
    .table-premium thead {
        background: #f8fafd;
        border-bottom: 1px solid #eef2f8;
    }
    .table-premium th {
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #334155;
        padding: 1rem;
    }
    .table-premium td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
    }
    .badge-premium-success {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.7rem;
    }
    .alert-premium {
        border-radius: 20px;
        border-left: 5px solid #10b981;
        background: #e6f7e6;
        color: #065f46;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="premium-card">
            <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-cash-register me-2" style="color: #d4af37;"></i> Riwayat Penjualan (Sales)</h5>
                    <p class="text-muted small mt-1">Kelola semua transaksi penjualan aksesoris</p>
                </div>
                <a href="<?= base_url('sales/create') ?>" class="btn btn-premium-primary">
                    <i class="fas fa-cart-plus me-1"></i> Buat Penjualan Baru
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-premium alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Tanggal</th>
                                <th>Customer</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($sales as $s) : ?>
                                <tr>
                                    <td><strong class="text-dark">#SO-<?= $s['id'] ?></strong></td>
                                    <td><?= date('d/m/Y', strtotime($s['tanggal'])) ?></td>
                                    <td><?= esc($s['nama_customer']) ?></td>
                                    <td class="text-center">
                                        <span class="badge-premium-success"><i class="fas fa-check-circle me-1"></i> Selesai</span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-outline-info-premium">
                                            <i class="fas fa-eye me-1"></i> Detail
                                        </button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($sales)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-receipt fa-2x mb-2 d-block"></i> Belum ada data penjualan.
                                        <a href="<?= base_url('sales/create') ?>" class="btn btn-link btn-premium-primary mt-2">Buat Penjualan Sekarang</a>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>