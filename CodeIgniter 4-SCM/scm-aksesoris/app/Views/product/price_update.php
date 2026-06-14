<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-md-8 text-dark">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="fw-bold mb-0 text-primary">
                    <i class="fas fa-percentage me-2"></i>Update Harga Massal (Bulk Edit)
                </h5>
            </div>
            <div class="card-body p-4">
                
                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger alert-dismissible fade show small" role="alert">
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="alert alert-info small mb-4">
                    <i class="fas fa-info-circle me-1"></i> Fitur ini akan mengkalkulasi ulang harga produk secara otomatis berdasarkan persentase yang Anda masukkan. <strong>Hati-hati!</strong> Pastikan data yang dimasukkan sudah benar karena ini akan mengubah banyak data sekaligus.
                </div>

                <form action="<?= base_url('products/update-price-bulk') ?>" method="post" onsubmit="return confirm('Apakah Anda sangat yakin ingin mengubah harga secara massal? Aksi ini tidak dapat dibatalkan!');">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold">Target Kategori Produk</label>
                        <select name="kategori_id" class="form-select">
                            <option value="">Semua Kategori (Pilih ini untuk update seluruh produk)</option>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id'] ?>"><?= $cat['nama_kategori'] ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pilih kategori spesifik jika hanya ingin menaikkan harga pada kategori tertentu.</small>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Pilih Tipe Harga</label>
                            <select name="tipe_harga" class="form-select" required>
                                <option value="">-- Pilih --</option>
                                <option value="harga_beli">Harga Beli</option>
                                <option value="harga_jual">Harga Jual</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Persentase Kenaikan (%)</label>
                            <div class="input-group">
                                <input type="number" step="0.01" name="persentase" class="form-control" placeholder="Contoh: 10 atau 12.5" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <small class="text-muted">Gunakan minus (-) jika ingin menurunkan harga.</small>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= base_url('products') ?>" class="btn btn-light px-4 border">Batal</a>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="fas fa-bolt me-1"></i> Eksekusi Update
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>