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
    .badge-in {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.7rem;
    }
    .badge-out {
        background: #fee2e2;
        color: #b91c1c;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 700;
        font-size: 0.7rem;
    }
    .badge-adjust {
        background: #e0e7ff;
        color: #3730a3;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 700;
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
                    <h5 class="fw-bold mb-0"><i class="fas fa-exchange-alt me-2" style="color: #d4af37;"></i> Log Pergerakan Stok</h5>
                    <p class="text-muted small mt-1">Riwayat mutasi stok masuk, keluar, dan penyesuaian</p>
                </div>
                <a href="<?= base_url('stocks/adjustment') ?>" class="btn btn-premium-primary">
                    <i class="fas fa-sync-alt me-1"></i> Penyesuaian Stok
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
                                <th>Waktu</th>
                                <th>Nama Produk</th>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Qty</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($movements as $m) : ?>
                                <tr>
                                    <td class="small text-muted"><?= date('d/m/Y H:i', strtotime($m['created_at'])) ?></td>
                                    <td class="fw-semibold"><?= esc($m['nama_produk']) ?></td>
                                    <td class="text-center">
                                        <?php if ($m['tipe'] == 'IN') : ?>
                                            <span class="badge-in">IN</span>
                                        <?php elseif ($m['tipe'] == 'OUT') : ?>
                                            <span class="badge-out">OUT</span>
                                        <?php else : ?>
                                            <span class="badge-adjust">ADJUST</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center fw-bold <?= ($m['qty'] > 0) ? 'text-success' : 'text-danger' ?>">
                                        <?= ($m['qty'] > 0 ? '+' : '') . $m['qty'] ?>
                                    </td>
                                    <td class="small text-muted"><?= esc($m['keterangan']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($movements)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-box-open fa-2x mb-2 d-block"></i> Belum ada riwayat pergerakan stok.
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