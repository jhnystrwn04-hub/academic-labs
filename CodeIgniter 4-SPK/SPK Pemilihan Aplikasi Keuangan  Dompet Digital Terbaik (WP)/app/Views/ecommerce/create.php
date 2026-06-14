<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <div class="card shadow-sm border-0" style="border-radius: 12px; max-width: 600px; margin: 0 auto;">
        <div class="card-header bg-white py-3">
            <h5 class="m-0 font-weight-bold" style="color: #4f46e5;">Tambah Dompet Digital Baru</h5>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('ecommerce/store') ?>" method="post" enctype="multipart/form-data">
                <div class="form-group mb-3">
                    <label>Kode Dompet Digital</label>
                    <input type="text" class="form-control bg-light" value="Auto-generated" readonly style="border-radius: 8px; border: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                    <small class="text-muted">Kode akan digenerate otomatis oleh sistem.</small>
                </div>

                <div class="form-group mb-3">
                    <label>Nama Dompet Digital <span class="text-danger">*</span></label>
                    <input type="text" name="nama_ecommerce" class="form-control bg-light" value="<?= old('nama_ecommerce') ?>" required style="border-radius: 8px; border: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                </div>

                <div class="form-group mb-3">
                    <label>URL Website</label>
                    <input type="url" name="url_website" class="form-control bg-light" value="<?= old('url_website') ?>" placeholder="https://" style="border-radius: 8px; border: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                </div>

                <div class="form-group mb-3">
                    <label>Gambar Logo / Thumbnail <small class="text-muted">(Opsional, maks. 2MB: jpg/jpeg/png/gif/webp)</small></label>
                    <input type="file" name="gambar" class="form-control-file" accept="image/*" style="padding: 6px 0;">
                </div>

                <div class="form-group mb-4">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control bg-light" rows="4" style="border-radius: 8px; border: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05);"><?= old('deskripsi') ?></textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('ecommerce') ?>" class="btn btn-light" style="border-radius: 8px;">Batal</a>
                    <button type="submit" class="btn text-white" style="background-color: #4f46e5; border-radius: 8px;">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

