<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .card { border-radius: 12px; border: none; }
    .form-control { border-radius: 8px; border: none; background-color: #f8f9fa; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075) !important; padding: 10px 15px; }
    .btn { border-radius: 8px; }
    .text-indigo { color: #4f46e5; }
    .bg-indigo { background-color: #4f46e5; color: #fff; }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold text-indigo">Tambah Toko Sembako Baru</h5>
                </div>
                <div class="card-body">
                    
                    <?php if (session()->has('errors')): ?>
                        <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>

                    <form action="<?= base_url('toko_sembako/store') ?>" method="POST" enctype="multipart/form-data">
                        <div class="form-group row">
                            <label class="col-sm-3 col-form-label text-muted">Kode Toko</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" placeholder="Auto Generate" readonly>
                                <small class="text-info">* Kode akan di-generate otomatis setelah disimpan.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nama_toko" class="col-sm-3 col-form-label font-weight-bold">Nama Toko <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="nama_toko" name="nama_toko" value="<?= old('nama_toko') ?>" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="alamat" class="col-sm-3 col-form-label font-weight-bold">Alamat <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?= old('alamat') ?></textarea>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="kontak" class="col-sm-3 col-form-label font-weight-bold">Kontak</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="kontak" name="kontak" value="<?= old('kontak') ?>" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="jam_operasional" class="col-sm-3 col-form-label font-weight-bold">Jam Operasional</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="jam_operasional" name="jam_operasional" value="<?= old('jam_operasional') ?>" placeholder="Misal: 08:00 - 20:00">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="deskripsi" class="col-sm-3 col-form-label font-weight-bold">Deskripsi</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"><?= old('deskripsi') ?></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="gambar" class="col-sm-3 col-form-label font-weight-bold">Gambar Toko</label>
                            <div class="col-sm-9">
                                <input type="file" class="form-control-file mt-2" id="gambar" name="foto" accept="image/*"
                                       onchange="previewFoto(this)">
                                <img id="fotoPreview" src="#" alt="Preview" class="img-thumbnail mt-2 d-none" style="max-height: 140px; border-radius: 8px;">
                                <small class="text-muted d-block mt-1">Opsional. Format jpg/png/webp/gif maksimal 2MB.</small>
                            </div>
                        </div>

                        <hr class="mt-4 mb-4">
                        <div class="d-flex justify-content-end">
                            <a href="<?= base_url('toko_sembako') ?>" class="btn btn-light shadow-sm mr-2">Batal</a>
                            <button type="submit" class="btn btn-indigo shadow-sm px-4">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
<script>
function previewFoto(input) {
    const maxMB = 2;
    if (input.files && input.files[0]) {
        if (input.files[0].size > maxMB * 1024 * 1024) {
            Swal.fire('Ukuran Terlalu Besar', 'Maksimal ukuran file adalah 2MB.', 'warning');
            input.value = '';
            return;
        }
        const reader = new FileReader();
        const preview = document.getElementById('fotoPreview');
        reader.onload = e => { preview.src = e.target.result; preview.classList.remove('d-none'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
