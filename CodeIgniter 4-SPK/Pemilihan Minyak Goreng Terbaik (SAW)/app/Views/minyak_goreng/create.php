<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: 0; }
    .custom-input { border: 0; border-radius: 8px; }
</style>

<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 font-weight-bold text-dark"><i class="fas fa-plus-circle text-primary mr-2"></i>Tambah Minyak Goreng Baru</h5>
                </div>
                <div class="card-body">
                    <?php $validation = \Config\Services::validation(); ?>

                    <form action="<?= base_url('minyak-goreng/store') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small">Kode Alternatif</label>
                            <input type="text" class="form-control bg-light custom-input" placeholder="MXXX (Auto-Generated)" readonly>
                            <small class="form-text text-muted">Sistem akan menyematkan urutan kode unik secara otomatis setelah disimpan.</small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="nama_minyak" class="font-weight-bold text-dark small">Nama Merek / Produk <span class="text-danger">*</span></label>
                            <input type="text" name="nama_minyak" id="nama_minyak" value="<?= old('nama_minyak') ?>" class="form-control bg-light custom-input shadow-sm <?= ($validation->hasError('nama_minyak')) ? 'is-invalid' : '' ?>" placeholder="Contoh: Sunco Premium, Bimoli Spesial">
                            <?php if($validation->hasError('nama_minyak')) : ?>
                                <div class="invalid-feedback ml-1">
                                    <?= $validation->getError('nama_minyak') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-4">
                            <label for="deskripsi" class="font-weight-bold text-dark small">Deskripsi Singkat / Karakteristik <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control bg-light custom-input shadow-sm <?= ($validation->hasError('deskripsi')) ? 'is-invalid' : '' ?>" placeholder="Tulis rincian informasi seperti proses filtrasi, kejernihan, atau produsen minyak goreng..."><?= old('deskripsi') ?></textarea>
                            <?php if($validation->hasError('deskripsi')) : ?>
                                <div class="invalid-feedback ml-1">
                                    <?= $validation->getError('deskripsi') ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="form-group mb-4">
                            <label for="gambar" class="font-weight-bold text-dark small">Foto Produk (Opsional)</label>
                            <input type="file" name="gambar" id="gambar" accept="image/*" class="form-control-file bg-light p-2 custom-input shadow-sm">
                        </div>

                        <div class="d-flex justify-content-end align-items-center">
                            <a href="<?= base_url('minyak-goreng') ?>" class="btn btn-light font-weight-bold text-muted mr-2" style="border-radius: 8px;">Batal</a>
                            <button type="submit" class="btn btn-indigo font-weight-bold px-4">
                                <i class="fas fa-save mr-2"></i>Simpan Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>