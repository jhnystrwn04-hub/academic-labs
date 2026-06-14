<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* reuse style dari create.php, bisa ditambah jika perlu */
    .premium-card { background: #fff; border-radius: 28px; box-shadow: 0 12px 30px rgba(0,0,0,0.05); overflow: hidden; }
    .card-header-premium { background: #fff; border-bottom: 1px solid #f0f2f5; padding: 1.2rem 1.8rem; }
    .form-control-premium, .form-select-premium { border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 0.7rem 1rem; }
    .form-control-premium:focus, .form-select-premium:focus { border-color: #d4af37; box-shadow: 0 0 0 3px rgba(212,175,55,0.2); }
    .btn-premium-warning { background: linear-gradient(95deg, #d97706, #b45309); border: none; border-radius: 40px; padding: 0.6rem 1.6rem; font-weight: 500; color: white; }
    .btn-light-premium { border-radius: 40px; padding: 0.6rem 1.6rem; background: #f1f5f9; color: #334155; }
    .form-label { font-weight: 600; font-size: 0.85rem; color: #1e293b; }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="premium-card">
            <div class="card-header-premium">
                <h5 class="fw-bold mb-0"><i class="fas fa-edit me-2" style="color: #d4af37;"></i> Edit Produk</h5>
                <p class="text-muted small mt-1">Ubah informasi produk yang sudah ada</p>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('products/update/' . $product['id']) ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control form-control-premium" value="<?= esc($product['nama_produk']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select form-select-premium" required>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id'] ?>" <?= ($product['kategori_id'] == $cat['id']) ? 'selected' : '' ?>>
                                    <?= esc($cat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control form-control-premium" value="<?= $product['harga_beli'] ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control form-control-premium" value="<?= $product['harga_jual'] ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Batas Minimum Stok</label>
                        <input type="number" name="min_stok" class="form-control form-control-premium" value="<?= $product['min_stok'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Stok Saat Ini (Readonly)</label>
                        <input type="text" class="form-control bg-light" value="<?= $product['stok'] ?> unit" readonly disabled>
                        <small class="text-muted">Stok hanya berubah melalui transaksi pembelian/penjualan</small>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('products') ?>" class="btn btn-light-premium">Batal</a>
                        <button type="submit" class="btn btn-premium-warning"><i class="fas fa-sync-alt me-1"></i> Update Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>