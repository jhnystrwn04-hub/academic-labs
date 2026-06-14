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
            <h5 class="m-0 font-weight-bold text-indigo">Edit Data Kriteria</h5>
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
                <i class="fas fa-info-circle"></i> Total bobot saat ini (termasuk kriteria ini): <strong><?= number_format($totalBobot, 4) ?></strong> / 1.0000
            </div>

            <form action="<?= base_url('kriteria/update/'.$kriteria['id']) ?>" method="post" class="bg-white p-4" style="border-radius: 8px; border: 1px solid #e5e7eb;">
                
                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Kode Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="kode_kriteria" class="form-control bg-light" value="<?= old('kode_kriteria', $kriteria['kode_kriteria']) ?>" required style="border-radius: 8px; border: 0;">
                    </div>
                    <div class="col-md-8 form-group mb-3">
                        <label class="font-weight-bold">Nama Kriteria <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kriteria" class="form-control bg-light" value="<?= old('nama_kriteria', $kriteria['nama_kriteria']) ?>" required style="border-radius: 8px; border: 0;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Bobot <span class="text-danger">*</span></label>
                        <input type="number" name="bobot" id="inputBobot" class="form-control bg-light text-indigo font-weight-bold" value="<?= old('bobot', (float)$kriteria['bobot']) ?>" step="0.0001" min="0" max="1" required style="border-radius: 8px; border: 0;">
                        <small id="infoSisaBobot" class="text-muted mt-1 d-block"></small>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Jenis Kriteria <span class="text-danger">*</span></label>
                        <select name="jenis" class="form-control bg-light" required style="border-radius: 8px; border: 0;">
                            <option value="benefit" <?= old('jenis', $kriteria['jenis']) == 'benefit' ? 'selected' : '' ?>>Benefit (Keuntungan)</option>
                            <option value="cost" <?= old('jenis', $kriteria['jenis']) == 'cost' ? 'selected' : '' ?>>Cost (Biaya)</option>
                        </select>
                    </div>
                    <div class="col-md-4 form-group mb-3">
                        <label class="font-weight-bold">Satuan</label>
                        <input type="text" name="satuan" class="form-control bg-light" value="<?= old('satuan', $kriteria['satuan']) ?>" style="border-radius: 8px; border: 0;">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 form-group mb-3">
                        <label class="font-weight-bold">Urutan <span class="text-danger">*</span></label>
                        <input type="number" name="urutan" class="form-control bg-light" value="<?= old('urutan', $kriteria['urutan']) ?>" required style="border-radius: 8px; border: 0;">
                    </div>
                    <div class="col-md-9 form-group mb-4">
                        <label class="font-weight-bold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control bg-light" value="<?= old('keterangan', $kriteria['keterangan']) ?>" style="border-radius: 8px; border: 0;">
                    </div>
                </div>

                <hr class="mt-0">
                <div class="d-flex justify-content-between">
                    <a href="<?= base_url('kriteria') ?>" class="btn btn-light" style="border-radius: 8px;">Batal</a>
                    <button type="submit" class="btn btn-indigo" style="border-radius: 8px;"><i class="fas fa-save"></i> Update Data</button>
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
    const bobotAwalKriteriaIni = <?= (float)$kriteria['bobot'] ?>;
    const totalTanpaKriteriaIni = totalExisting - bobotAwalKriteriaIni;
    
    function hitungSisa() {
        let val = parseFloat(inputBobot.value) || 0;
        let sisaAkhir = 1.0000 - (totalTanpaKriteriaIni + val);
        
        if(sisaAkhir < -0.0001) {
            infoSisaBobot.innerHTML = `<span class="text-danger font-weight-bold">Melebihi total batas!</span>`;
        } else if (Math.abs(sisaAkhir) <= 0.0001) {
            infoSisaBobot.innerHTML = `<span class="text-success font-weight-bold">Total pas 1.0000</span>`;
        } else {
            infoSisaBobot.innerHTML = `<span class="text-warning font-weight-bold">Sisa slot: ${sisaAkhir.toFixed(4)}</span>`;
        }
    }

    inputBobot.addEventListener('input', hitungSisa);
    hitungSisa(); // Run on load
});
</script>
<?= $this->endSection() ?>

