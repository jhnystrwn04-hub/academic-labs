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
        transition: all 0.2s;
        color: white;
    }
    .btn-premium-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 15px -8px rgba(0,0,0,0.2);
        color: white;
    }
    .btn-outline-success-premium {
        border-radius: 40px;
        padding: 0.3rem 1rem;
        font-weight: 500;
        font-size: 0.75rem;
        border: 1px solid #10b981;
        color: #065f46;
        background: #ecfdf5;
        transition: 0.2s;
    }
    .btn-outline-success-premium:hover {
        background: #10b981;
        color: white;
        border-color: #10b981;
    }
    .table-premium thead {
        background: #f8fafd;
        border-bottom: 1px solid #eef2f8;
    }
    .table-premium th {
        font-weight: 600;
        font-size: 0.8rem;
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
    .badge-premium-pending {
        background: #fef3c7;
        color: #b45309;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
    }
    .badge-premium-success {
        background: #d1fae5;
        color: #065f46;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.7rem;
        text-transform: uppercase;
    }
    .alert-premium {
        border-radius: 20px;
        border-left: 5px solid #10b981;
        background: #e6f7e6;
        color: #065f46;
    }
    .alert-premium-danger {
        border-left-color: #dc2626;
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="premium-card">
            <div class="card-header-premium d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-shopping-cart me-2" style="color: #d4af37;"></i> Riwayat Pembelian (PO)</h5>
                    <p class="text-muted small mt-1">Kelola Purchase Order & konfirmasi penerimaan barang</p>
                </div>
                <a href="<?= base_url('purchases/create') ?>" class="btn btn-premium-primary">
                    <i class="fas fa-plus me-1"></i> Buat PO Baru
                </a>
            </div>
            <div class="card-body p-0">
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="alert alert-premium alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-premium-danger alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th>No. PO</th>
                                <th>Tanggal</th>
                                <th>Supplier</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($purchases as $p) : ?>
                                <tr>
                                    <td><strong class="text-dark">#PO-<?= $p['id'] ?></strong></td>
                                    <td><?= date('d/m/Y', strtotime($p['tanggal'])) ?></td>
                                    <td><?= esc($p['nama_supplier']) ?></td>
                                    <td class="text-center">
                                        <?php if ($p['status'] == 'pending') : ?>
                                            <span class="badge-premium-pending"><i class="fas fa-clock me-1"></i> Pending</span>
                                        <?php else : ?>
                                            <span class="badge-premium-success"><i class="fas fa-check-circle me-1"></i> Diterima</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($p['status'] == 'pending') : ?>
                                            <form action="<?= base_url('purchases/terima/' . $p['id']) ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-outline-success-premium" onclick="return confirm('Proses penerimaan barang? Stok produk akan otomatis bertambah.')">
                                                    <i class="fas fa-check-circle me-1"></i> Terima Barang
                                                </button>
                                            </form>
                                        <?php else : ?>
                                            <button class="btn btn-light border-0 bg-light text-success fw-semibold px-3 py-1 rounded-pill" disabled style="font-size:0.7rem;">
                                                <i class="fas fa-check-double me-1"></i> Selesai
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($purchases)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-receipt fa-2x mb-2 d-block"></i> Belum ada transaksi pembelian.
                                        <a href="<?= base_url('purchases/create') ?>" class="btn btn-link btn-premium-primary mt-2">Buat PO Sekarang</a>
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