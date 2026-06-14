<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="font-weight-bold text-indigo">Edit Data Pupuk</h5>
    </div>
    <div class="card-body">
        <?php if(session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('pupuk/update/' . $pupuk['id']) ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="form-group">
                <label>Nama Pupuk <span class="text-danger">*</span></label>
                <input type="text" name="nama_pupuk" class="form-control" value="<?= old('nama_pupuk', $pupuk['nama_pupuk']) ?>" required>
            </div>
            <div class="form-group">
                <label>Jenis Pupuk <span class="text-danger">*</span></label>
                <select name="jenis_pupuk" class="form-control" required>
                    <option value="">Pilih Jenis</option>
                    <option value="Organik" <?= old('jenis_pupuk', $pupuk['jenis_pupuk']) == 'Organik' ? 'selected' : '' ?>>Organik</option>
                    <option value="Anorganik" <?= old('jenis_pupuk', $pupuk['jenis_pupuk']) == 'Anorganik' ? 'selected' : '' ?>>Anorganik</option>
                    <option value="Hayati" <?= old('jenis_pupuk', $pupuk['jenis_pupuk']) == 'Hayati' ? 'selected' : '' ?>>Hayati</option>
                </select>
            </div>
            <div class="form-group">
                <label>Gambar (Opsional)</label>
                <input type="file" name="gambar" class="form-control-file" accept="image/*">
                <small class="text-muted">Maksimal 2MB (jpg/jpeg/png/gif/webp). Biarkan kosong jika tidak ingin mengubah gambar.</small>
                <?php if(!empty($pupuk['gambar'])): ?>
                    <div class="mt-2">
                        <img src="<?= base_url('uploads/pupuk/' . $pupuk['gambar']) ?>" alt="Gambar Pupuk" width="100" class="img-thumbnail">
                    </div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi" class="form-control" rows="3"><?= old('deskripsi', $pupuk['deskripsi']) ?></textarea>
            </div>
            <button type="submit" class="btn btn-indigo">Update</button>
            <a href="<?= base_url('pupuk') ?>" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
