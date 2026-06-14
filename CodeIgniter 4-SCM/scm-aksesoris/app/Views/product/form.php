<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .premium-card { background: #fff; border-radius: 28px; box-shadow: 0 12px 30px rgba(0,0,0,0.05); overflow: hidden; }
    .card-header-premium { background: #fff; border-bottom: 1px solid #f0f2f5; padding: 1.2rem 1.8rem; }
    .form-control-premium, .form-select-premium { border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 0.7rem 1rem; transition: 0.2s; }
    .form-control-premium:focus, .form-select-premium:focus { border-color: #d4af37; box-shadow: 0 0 0 3px rgba(212,175,55,0.2); }
    .btn-premium-primary { background: linear-gradient(95deg, #0f172a, #1e293b); border: none; border-radius: 40px; padding: 0.6rem 1.6rem; font-weight: 500; }
    .btn-premium-warning { background: linear-gradient(95deg, #d97706, #b45309); border: none; border-radius: 40px; padding: 0.6rem 1.6rem; color: white; }
    .btn-light-premium { border-radius: 40px; padding: 0.6rem 1.6rem; background: #f1f5f9; color: #334155; }
    .form-label { font-weight: 600; font-size: 0.85rem; color: #1e293b; margin-bottom: 0.4rem; }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="premium-card">
            <div class="card-header-premium">
                <h5 class="fw-bold mb-0">
                    <i class="fas <?= isset($product) ? 'fa-edit' : 'fa-plus-circle' ?> me-2" style="color: #d4af37;"></i>
                    <?= isset($product) ? 'Edit Produk' : 'Tambah Produk Baru' ?>
                </h5>
                <p class="text-muted small mt-1"><?= isset($product) ? 'Ubah data produk yang tersimpan' : 'Lengkapi form di bawah untuk menambah produk' ?></p>
            </div>
            <div class="card-body p-4">
                <form action="<?= isset($product) ? base_url('products/update/' . $product['id']) : base_url('products/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control form-control-premium" 
                               value="<?= old('nama_produk', $product['nama_produk'] ?? '') ?>" 
                               placeholder="Contoh: Anting Emas Putih" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id'] ?>" 
                                    <?= (old('kategori_id', $product['kategori_id'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                    <?= esc($cat['nama_kategori']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Beli (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">Rp</span>
                                <input type="number" name="harga_beli" class="form-control form-control-premium" 
                                       value="<?= old('harga_beli', $product['harga_beli'] ?? '') ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Jual (Rp)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">Rp</span>
                                <input type="number" name="harga_jual" class="form-control form-control-premium" 
                                       value="<?= old('harga_jual', $product['harga_jual'] ?? '') ?>" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Batas Minimum Stok</label>
                            <input type="number" name="min_stok" class="form-control form-control-premium" 
                                   value="<?= old('min_stok', $product['min_stok'] ?? 0) ?>" required>
                            <small class="text-muted">Akan muncul peringatan jika stok ≤ angka ini</small>
                        </div>
                        <?php if (isset($product)) : ?>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok Saat Ini</label>
                            <input type="text" class="form-control bg-light" value="<?= $product['stok'] ?> unit" readonly disabled>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('products') ?>" class="btn btn-light-premium">Batal</a>
                        <button type="submit" class="btn <?= isset($product) ? 'btn-premium-warning' : 'btn-premium-primary' ?>">
                            <i class="fas <?= isset($product) ? 'fa-sync-alt' : 'fa-save' ?> me-1"></i>
                            <?= isset($product) ? 'Update Produk' : 'Simpan Produk' ?>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>