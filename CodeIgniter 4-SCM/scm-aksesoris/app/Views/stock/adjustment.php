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
    .form-control-premium, .form-select-premium {
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 0.7rem 1rem;
        transition: 0.2s;
    }
    .form-control-premium:focus, .form-select-premium:focus {
        border-color: #d4af37;
        box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.2);
        outline: none;
    }
    .btn-premium-primary {
        background: linear-gradient(95deg, #0f172a, #1e293b);
        border: none;
        padding: 0.6rem 1.6rem;
        border-radius: 40px;
        font-weight: 500;
        transition: 0.2s;
        color: white;
    }
    .btn-premium-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 8px 15px -8px rgba(0,0,0,0.2);
    }
    .btn-light-premium {
        border-radius: 40px;
        padding: 0.6rem 1.6rem;
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
    .label-premium {
        font-weight: 600;
        font-size: 0.8rem;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }
    .form-text-premium {
        font-size: 0.7rem;
        color: #64748b;
        margin-top: 0.3rem;
    }
    .alert-premium-danger {
        border-radius: 20px;
        border-left: 5px solid #dc2626;
        background: #fee2e2;
        color: #991b1b;
    }
</style>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="premium-card">
            <div class="card-header-premium">
                <h5 class="fw-bold mb-0"><i class="fas fa-calculator me-2" style="color: #d4af37;"></i> Penyesuaian Stok (Stock Opname)</h5>
                <p class="text-muted small mt-1">Koreksi stok fisik karena rusak, hilang, atau kelebihan</p>
            </div>
            <div class="card-body p-4">
                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-premium-danger alert-dismissible fade show mb-3" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('stocks/store-adjustment') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label class="label-premium">Pilih Produk</label>
                        <select name="produk_id" class="form-select form-select-premium" required>
                            <option value="">-- Pilih Produk --</option>
                            <?php foreach ($products as $p) : ?>
                                <option value="<?= $p['id'] ?>"><?= esc($p['nama_produk']) ?> (Stok: <?= $p['stok'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="label-premium">Qty Penyesuaian</label>
                        <input type="number" name="qty" class="form-control form-control-premium" placeholder="Contoh: -5 atau 5" required>
                        <div class="form-text-premium">
                            <i class="fas fa-info-circle me-1"></i> Gunakan tanda minus (-) jika stok berkurang (rusak/hilang). Positif jika kelebihan stok.
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="label-premium">Keterangan</label>
                        <textarea name="keterangan" class="form-control form-control-premium" rows="3" placeholder="Contoh: Barang rusak saat penyimpanan, Kelebihan stok hasil opname..."></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-premium-primary">
                            <i class="fas fa-save me-1"></i> Simpan Penyesuaian
                        </button>
                        <a href="<?= base_url('stocks') ?>" class="btn btn-light-premium text-center">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>