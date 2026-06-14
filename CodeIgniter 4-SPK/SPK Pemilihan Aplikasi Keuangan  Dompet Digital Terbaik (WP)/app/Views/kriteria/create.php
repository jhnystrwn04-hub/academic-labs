<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .btn-indigo { background-color: #4f46e5; color: white; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid">
    <div class="card card-custom shadow-sm mx-auto" style="max-width: 700px;">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-indigo">Tambah Kriteria Baru</h5>
        </div>
        <div class="card-body bg-light" style="border-radius: 0 0 12px 12px;">
            
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger" style="border-radius: 8px;">
                    <ul class="mb-0">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="alert alert-info border-0" style="border-radius: 8px; background-color: #e0e7ff; color: #3730a3;">
                <i class="fas fa-info-circle"></i> Total bobot saat ini: <strong><?= number_format($totalBobot, 4) ?></strong> / 1.0000
                <br>Sisa alokasi bobot maksimal yang bisa ditambahkan: <strong><span id="sisaBobotAwal"><?= number_format(max(0, 1.0000 - $totalBobot), 4) ?></span></strong>
            </div>

            <form action="<?= base_url('kriteria/store') ?>" method="post" class="bg-white p-4" style="border-radius: 8px; border: 1px solid #e5e7eb;">
                
                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Kode Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="kode_kriteria" class="form-control bg-light" value="<?= old('kode_kriteria') ?>" required placeholder="C1" style="border-radius: 8px; border: 0;">
                    </div>
                    <div class="col-md-8 form-group mb-3">
                        <label class="font-weight-bold">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" class="form-control bg-light" value="<?= old('nama_kriteria') ?>" required placeholder="Contoh: Kualitas Produk" style="border-radius: 8px; border: 0;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Bobot <span class="text-danger">*</span></label>
                        <input type="number" name="bobot" id="inputBobot" class="form-control bg-light text-indigo font-weight-bold" value="<?= old('bobot') ?>" step="0.0001" min="0" max="1" required placeholder="0.xxxx" style="border-radius: 8px; border: 0;">
                        <small id="infoSisaBobot" class="text-muted mt-1 d-block">Sisa bobot: -</small>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Jenis Kriteria <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-control bg-light" required style="border-radius: 8px; border: 0;">
                            <option value="">-- Pilih --</option>
                            <option value="benefit" <?= old('jenis') == 'benefit' ? 'selected' : '' ?>>Benefit (Keuntungan)</option>
                            <option value="cost" <?= old('jenis') == 'cost' ? 'selected' : '' ?>>Cost (Biaya)</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Satuan</label>
                        <input type="text" name="satuan" class="form-control bg-light" value="<?= old('satuan') ?>" placeholder="Contoh: Poin, Juta" style="border-radius: 8px; border: 0;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold">Urutan <span class="text-danger">*</span></label>
                        <input type="number" name="urutan" class="form-control bg-light" value="<?= old('urutan', 0) ?>" required style="border-radius: 8px; border: 0;">
                    </div>
                    <div class="col-md-9 form-group mb-4">
                        <label class="font-weight-bold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control bg-light" value="<?= old('keterangan') ?>" placeholder="Opsional" style="border-radius: 8px; border: 0;">
                    </div>
                </div>

                <hr class="mt-0">
                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('kriteria') ?>" class="btn btn-light" style="border-radius: 8px;">Batal</a>
                    <button type="submit" class="btn btn-indigo" style="border-radius: 8px;"><i class="fas fa-save"></i> Simpan Kriteria</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const inputBobot = document.getElementById('inputBobot');
    const infoSisaBobot = document.getElementById('infoSisaBobot');
    const totalExisting = <?= $totalBobot ?>;
    
    inputBobot.addEventListener('input', function() {
        let val = parseFloat(this.value) || 0;
        let sisaAkhir = 1.0000 - (totalExisting + val);
        
        if(sisaAkhir < 0) {
            infoSisaBobot.innerHTML = `<span class="text-danger font-weight-bold">Melebihi batas! (-${Math.abs(sisaAkhir).toFixed(4)})</span>`;
        } else {
            infoSisaBobot.innerHTML = `<span class="text-success font-weight-bold">Sisa tersedia: ${sisaAkhir.toFixed(4)}</span>`;
        }
    });
});
</script>
<?= $this->endSection() ?>

