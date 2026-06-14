<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm" style="border-radius: 12px; max-width: 800px; margin: 0 auto;">
    <div class="card-header bg-white border-0 pt-4">
        <h5 class="text-indigo font-weight-bold mb-0">Edit Kriteria: <?= esc($kriteria['kode_kriteria']) ?></h5>
    </div>
    <div class="card-body">
        
        <div class="alert alert-light border-0 shadow-sm mb-4" style="border-radius: 8px;">
            <i class="fa fa-info-circle text-indigo mr-2"></i> Total Bobot saat ini di sistem: <strong><?= number_format($total_bobot, 4) ?></strong>
        </div>

        <?php if (session()->getFlashdata('errors')) : ?>
            <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('kriteria/update/' . $kriteria['id']) ?>" method="post">
            <?= csrf_field() ?>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Kode Kriteria</label>
                    <input type="text" name="kode_kriteria" class="form-control border-0 bg-light shadow-sm" value="<?= old('kode_kriteria', $kriteria['kode_kriteria']) ?>" readonly style="border-radius: 8px; cursor: not-allowed;">
                    <small class="text-muted">Kode kriteria tidak dapat diubah.</small>
                </div>
                
                <div class="col-md-6 form-group">
                    <label class="font-weight-bold text-dark">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria" class="form-control border-0 bg-light shadow-sm" value="<?= old('nama_kriteria', $kriteria['nama_kriteria']) ?>" required style="border-radius: 8px;">
                </div>
                
                <div class="col-md-4 form-group mt-2">
                    <label class="font-weight-bold text-dark">Bobot Kriteria</label>
                    <input type="number" step="0.0001" min="0" max="1" name="bobot" class="form-control border-0 bg-light shadow-sm" value="<?= old('bobot', $kriteria['bobot']) ?>" required style="border-radius: 8px;">
                </div>
                
                <div class="col-md-4 form-group mt-2">
                    <label class="font-weight-bold text-dark">Jenis Atribut</label>
                    <select name="jenis" class="form-control border-0 bg-light shadow-sm" required style="border-radius: 8px;">
                        <option value="benefit" <?= old('jenis', $kriteria['jenis']) == 'benefit' ? 'selected' : '' ?>>Benefit (Maksimal)</option>
                        <option value="cost" <?= old('jenis', $kriteria['jenis']) == 'cost' ? 'selected' : '' ?>>Cost (Minimal)</option>
                    </select>
                </div>
                
                <div class="col-md-4 form-group mt-2">
                    <label class="font-weight-bold text-dark">Satuan (Opsional)</label>
                    <input type="text" name="satuan" class="form-control border-0 bg-light shadow-sm" value="<?= old('satuan', $kriteria['satuan']) ?>" placeholder="Hari, %, Kg, dll" style="border-radius: 8px;">
                </div>

                <div class="col-md-12 form-group mt-2">
                    <label class="font-weight-bold text-dark">Keterangan Tambahan</label>
                    <textarea name="keterangan" class="form-control border-0 bg-light shadow-sm" rows="3" style="border-radius: 8px;"><?= old('keterangan', $kriteria['keterangan']) ?></textarea>
                </div>
                
                <div class="col-md-12 form-group">
                    <label class="font-weight-bold text-dark">Urutan Tampil (Opsional)</label>
                    <input type="number" name="urutan" class="form-control border-0 bg-light shadow-sm" value="<?= old('urutan', $kriteria['urutan']) ?>" placeholder="0" style="border-radius: 8px;">
                </div>

                <div class="col-md-12 mt-4 text-right border-top pt-4">
                    <a href="<?= base_url('kriteria') ?>" class="btn btn-light px-4 shadow-sm font-weight-bold text-secondary" style="border-radius: 8px;">Batal</a>
                    <button type="submit" class="btn btn-indigo px-4 shadow-sm text-white font-weight-bold" style="border-radius: 8px;">💾 Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>