<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h4 class="font-weight-bold text-dark mb-0">Edit Data: <?= esc($faskes['nama_faskes']) ?></h4>
                </div>
                <div class="card-body">
                    <?php if (session()->has('errors')): ?>
                        <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('faskes/update/' . $faskes['id']) ?>" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted"><small>Kode Faskes</small></label>
                            <input type="text" class="form-control bg-light shadow-sm border-0 font-weight-bold" style="border-radius: 8px;" value="<?= esc($faskes['kode_faskes']) ?>" readonly>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted"><small>Nama Fasilitas Kesehatan <span class="text-danger">*</span></small></label>
                            <input type="text" name="nama_faskes" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('nama_faskes', $faskes['nama_faskes']) ?>" required>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted"><small>Alamat <span class="text-danger">*</span></small></label>
                            <textarea name="alamat" rows="3" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" required><?= old('alamat', $faskes['alamat']) ?></textarea>
                        </div>

                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted"><small>Foto/Gambar Faskes</small></label>
                            <?php if (!empty($faskes['gambar'])): ?>
                                <div class="mb-2">
                                    <img src="<?= base_url('uploads/faskes/' . $faskes['gambar']) ?>" alt="Gambar Faskes" class="img-thumbnail" style="max-height: 150px; border-radius: 8px;">
                                </div>
                            <?php endif; ?>
                            <input type="file" name="gambar" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" accept="image/*">
                            <small class="text-muted">Kosongkan jika tidak ingin mengubah gambar. Maksimal 2MB, format JPG/PNG/WEBP.</small>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Latitude</small></label>
                                <input type="number" step="any" name="latitude" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('latitude', $faskes['latitude']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Longitude</small></label>
                                <input type="number" step="any" name="longitude" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('longitude', $faskes['longitude']) ?>">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Telepon</small></label>
                                <input type="text" name="telepon" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('telepon', $faskes['telepon']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Status BPJS</small></label>
                                <select name="status_bpjs" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;">
                                    <option value="Menerima BPJS" <?= old('status_bpjs', $faskes['status_bpjs']) == 'Menerima BPJS' ? 'selected' : '' ?>>Menerima BPJS</option>
                                    <option value="Tidak Menerima" <?= old('status_bpjs', $faskes['status_bpjs']) == 'Tidak Menerima' ? 'selected' : '' ?>>Tidak Menerima</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end border-top pt-3">
                            <a href="<?= base_url('faskes') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px;">Batal</a>
                            <button type="submit" class="btn text-white shadow-sm" style="background-color: #0ba360; border-radius: 8px;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>