<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .premium-card {
        background: #ffffff;
        border-radius: 28px;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.05);
        overflow: hidden;
    }
    .card-header-premium {
        background: #fff;
        border-bottom: 1px solid #f0f2f5;
        padding: 1.2rem 1.8rem;
    }
    .form-control-premium, .form-select-premium {
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.7rem 1rem;
        transition: 0.2s;
    }
    .form-control-premium:focus, .form-select-premium:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
    }
    .btn-premium-primary {
        background: linear-gradient(95deg, #0f172a, #1e293b);
        border: none;
        padding: 0.6rem 1.6rem;
        border-radius: 40px;
        font-weight: 500;
    }
    .btn-light-premium {
        border-radius: 40px;
        padding: 0.6rem 1.6rem;
        background: #f1f5f9;
        color: #334155;
    }
    .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 0.5rem;
        color: #1e293b;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="premium-card">
            <div class="card-header-premium">
                <h5 class="fw-bold mb-0"><i class="fas fa-plus-circle me-2" style="color: #d4af37;"></i> Tambah Produk Baru</h5>
                <p class="text-muted small mt-1">Lengkapi data produk di bawah ini</p>
            </div>
            <div class="card-body p-4">
                <form action="<?= base_url('products/store') ?>" method="post">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" class="form-control form-control-premium" placeholder="Contoh: Kalung Titanium Silver" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id'] ?>"><?= esc($cat['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Beli (Rp)</label>
                            <input type="number" name="harga_beli" class="form-control form-control-premium" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga Jual (Rp)</label>
                            <input type="number" name="harga_jual" class="form-control form-control-premium" placeholder="0" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Batas Minimum Stok</label>
                        <input type="number" name="min_stok" class="form-control form-control-premium" value="0" required>
                        <small class="text-muted">Peringatan stok habis akan muncul jika stok ≤ angka ini</small>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="<?= base_url('products') ?>" class="btn btn-light-premium">Batal</a>
                        <button type="submit" class="btn btn-premium-primary"><i class="fas fa-save me-1"></i> Simpan Produk</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>