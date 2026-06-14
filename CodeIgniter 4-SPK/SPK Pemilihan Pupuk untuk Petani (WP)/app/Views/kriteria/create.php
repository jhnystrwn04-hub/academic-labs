<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm" style="border-radius: 12px; max-width: 800px; margin: 0 auto;">
    <div class="card-header bg-white border-0 pt-4">
        <h5 class="text-indigo font-weight-bold mb-0">Tambah Kriteria Baru</h5>
    </div>
    <div class="card-body">
        <div class="alert alert-light border-0 shadow-sm mb-4">
            <i class="fa fa-info-circle text-indigo"></i> Total Bobot saat ini di sistem: <strong><?= number_format($total_bobot, 4) ?></strong>.
        </div>

        <form action="<?= base_url('kriteria/store') ?>" method="post" id="formKriteria">
            <div class="row">
                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Kode Kriteria</label>
                    <input type="text" name="kode_kriteria" class="form-control border-0 bg-light shadow-sm" value="<?= old('kode_kriteria') ?>" placeholder="Contoh: C1" required style="border-radius: 8px;">
                </div>
                <div class="col-md-6 form-group">
                    <label class="font-weight-bold">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria" class="form-control border-0 bg-light shadow-sm" value="<?= old('nama_kriteria') ?>" required style="border-radius: 8px;">
                </div>
                <div class="col-md-4 form-group">
                    <label class="font-weight-bold">Bobot Kriteria</label>
                    <input type="number" step="0.0001" min="0" max="1" name="bobot" id="bobotInput" class="form-control border-0 bg-light shadow-sm" value="<?= old('bobot') ?>" placeholder="0.xxxx" required style="border-radius: 8px;">
                </div>
                <div class="col-md-4 form-group">
                    <label class="font-weight-bold">Jenis Atribut</label>
                    <select name="jenis" class="form-control border-0 bg-light shadow-sm" required style="border-radius: 8px;">
                        <option value="benefit" <?= old('jenis') == 'benefit' ? 'selected' : '' ?>>Benefit (Maksimal)</option>
                        <option value="cost" <?= old('jenis') == 'cost' ? 'selected' : '' ?>>Cost (Minimal)</option>
                    </select>
                </div>
                <div class="col-md-4 form-group">
                    <label class="font-weight-bold">Satuan (Opsional)</label>
                    <input type="text" name="satuan" class="form-control border-0 bg-light shadow-sm" value="<?= old('satuan') ?>" placeholder="Hari, %, Kg, dll" style="border-radius: 8px;">
                </div>
                <div class="col-md-12 mt-4 text-right">
                    <a href="<?= base_url('kriteria') ?>" class="btn btn-light px-4" style="border-radius: 8px;">Batal</a>
                    <button type="submit" class="btn btn-indigo px-4" style="border-radius: 8px;">Simpan Kriteria</button>
                </div>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('formKriteria').addEventListener('submit', function(e) {
    let currentTotal = <?= $total_bobot ?>;
    let newBobot = parseFloat(document.getElementById('bobotInput').value) || 0;
    if ((currentTotal + newBobot) > 1.00005) {
        e.preventDefault();
        let sisa = 1.0000 - currentTotal;
        Swal.fire({
            title: 'Gagal', 
            text: 'Total bobot akan melebihi 1.0000! Maksimal bobot yang bisa ditambahkan adalah ' + (sisa > 0 ? sisa.toFixed(4) : 0), 
            icon: 'error'
        });
    }
});
</script>
<?= $this->endSection() ?>