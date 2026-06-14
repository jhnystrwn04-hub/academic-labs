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
    }
    .btn-premium-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 15px -8px rgba(0,0,0,0.2);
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
    .badge-stok {
        background: #eef2ff;
        color: #1e3a8a;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.75rem;
    }
    .badge-stok-danger {
        background: #fee2e2;
        color: #b91c1c;
    }
    .action-icons .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0 3px;
        transition: 0.15s;
    }
    .btn-edit-icon {
        background: #ffedd5;
        color: #b45309;
    }
    .btn-delete-icon {
        background: #fee2e2;
        color: #b91c1c;
    }
    .btn-edit-icon:hover, .btn-delete-icon:hover {
        transform: scale(1.05);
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
                    <h5 class="fw-bold mb-0"><i class="fas fa-box me-2" style="color: #d4af37;"></i> Manajemen Produk</h5>
                    <p class="text-muted small mt-1">Kelola stok, harga, dan informasi produk</p>
                </div>
                <a href="<?= base_url('products/create') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Tambah Produk
                </a>
                <a href="<?= base_url('products/price-update') ?>" class="btn btn-info btn-sm text-white">
                    <i class="fas fa-bolt me-1"></i> Update Harga Massal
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
                    <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th class="text-end">Harga Beli</th>
                                <th class="text-end">Harga Jual</th>
                                <th class="text-center">Stok</th>
                                <th class="text-center">Min. Stok</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $key => $p) : ?>
                                <tr class="<?= ($p['stok'] <= $p['min_stok']) ? 'table-danger' : '' ?>">
                                    <td><?= $key + 1 ?></td>
                                    <td><span class="fw-bold"><?= esc($p['nama_produk']) ?></span></td>
                                    <td><?= esc($p['nama_kategori']) ?></td>
                                    <td class="text-end fw-medium">Rp <?= number_format($p['harga_beli'], 0, ',', '.') ?></td>
                                    <td class="text-end fw-medium">Rp <?= number_format($p['harga_jual'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <span class="badge-stok <?= ($p['stok'] <= $p['min_stok']) ? 'badge-stok-danger' : '' ?>">
                                            <?= $p['stok'] ?> unit
                                        </span>
                                    </td>
                                    <td class="text-center"><?= $p['min_stok'] ?></td>
                                    <td class="text-center action-icons">
                                        <a href="<?= base_url('products/edit/' . $p['id']) ?>" class="btn-icon btn-edit-icon"><i class="fas fa-pen"></i></a>
                                        <a href="<?= base_url('products/delete/' . $p['id']) ?>" class="btn-icon btn-delete-icon" onclick="return confirm('Hapus produk ini?')"><i class="fas fa-trash"></i></a>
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
<?= $this->endSection() ?>