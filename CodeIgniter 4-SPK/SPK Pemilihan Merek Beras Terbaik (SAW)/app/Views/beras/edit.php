<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .form-control { border: 0; background-color: #f8fafc; box-shadow: 0 1px 2px rgba(0,0,0,0.05) inset; border-radius: 8px; }
    .form-control:focus { background-color: #fff; border: 1px solid #c7d2fe; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h4 class="mb-0 font-weight-bold text-dark">Edit Data Beras</h4>
                </div>
                <div class="card-body">
                    <?php if (session()->has('errors')) : ?>
                        <div class="alert alert-danger" style="border-radius: 8px;">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $error) : ?>
                                    <li><?= $error ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif ?>

                    <form action="<?= base_url('beras/update/' . $beras['id']) ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small">Kode Beras</label>
                            <input type="text" class="form-control font-weight-bold" value="<?= esc($beras['kode_beras']) ?>" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small">Nama Beras <span class="text-danger">*</span></label>
                            <input type="text" name="nama_beras" class="form-control" value="<?= old('nama_beras', $beras['nama_beras']) ?>" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Jenis Beras <span class="text-danger">*</span></label>
                                <input type="text" name="jenis_beras" class="form-control" value="<?= old('jenis_beras', $beras['jenis_beras']) ?>" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Kemasan <span class="text-danger">*</span></label>
                                <input type="text" name="kemasan" class="form-control" value="<?= old('kemasan', $beras['kemasan']) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Harga per Karung/KG (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="harga_per_kg" class="form-control" value="<?= old('harga_per_kg', $beras['harga_per_kg']) ?>" required>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Produsen</label>
                                <input type="text" name="produsen" class="form-control" value="<?= old('produsen', $beras['produsen']) ?>">
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small">Deskripsi Singkat</label>
                            <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $beras['deskripsi']) ?></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-muted small">Gambar Beras (Biarkan kosong jika tidak diubah)</label>
                            <div class="d-flex align-items-center">
                                <?php if(!empty($beras['gambar'])): ?>
                                    <div class="mr-3 p-1 border bg-white rounded">
                                        <img src="<?= base_url('uploads/beras/'.$beras['gambar']) ?>" width="60" height="60" style="object-fit:cover; border-radius: 4px;" alt="Preview">
                                    </div>
                                <?php endif; ?>
                                <input type="file" name="gambar" class="form-control-file border p-2 bg-light w-100" accept="image/*" style="border-radius: 8px;">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end border-top pt-4">
                            <a href="<?= base_url('beras') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px;">Batal</a>
                            <button type="submit" class="btn btn-indigo shadow-sm px-4">Update Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>