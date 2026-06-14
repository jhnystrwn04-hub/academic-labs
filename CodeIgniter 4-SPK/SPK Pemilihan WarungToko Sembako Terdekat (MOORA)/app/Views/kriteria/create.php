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
                <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold text-indigo">Tambah Kriteria Baru</h5>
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

                    <form action="<?= base_url('kriteria/store') ?>" method="POST">
                        <div class="form-group row">
                            <label for="kode_kriteria" class="col-sm-3 col-form-label font-weight-bold">Kode Kriteria <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="kode_kriteria" name="kode_kriteria" value="<?= old('kode_kriteria') ?>" placeholder="C1, C2, dst." required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="nama_kriteria" class="col-sm-3 col-form-label font-weight-bold">Nama Kriteria <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="nama_kriteria" name="nama_kriteria" value="<?= old('nama_kriteria') ?>" placeholder="Misal: Harga, Pelayanan" required>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="jenis" class="col-sm-3 col-form-label font-weight-bold">Jenis <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <select class="form-control" id="jenis" name="jenis" required>
                                    <option value="" disabled selected>-- Pilih Jenis --</option>
                                    <option value="benefit" <?= old('jenis') == 'benefit' ? 'selected' : '' ?>>Benefit (Semakin besar semakin baik)</option>
                                    <option value="cost" <?= old('jenis') == 'cost' ? 'selected' : '' ?>>Cost (Semakin kecil semakin baik)</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="bobot" class="col-sm-3 col-form-label font-weight-bold">Bobot <span class="text-danger">*</span></label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control font-weight-bold text-indigo" id="bobot" name="bobot" step="0.0001" min="0" max="1" value="<?= old('bobot') ?>" placeholder="0.0000" required>
                                <div class="mt-2 p-2 bg-light rounded shadow-sm border">
                                    <small class="text-muted">Total Bobot Saat Ini: <strong><?= number_format($totalBobot, 4) ?></strong></small><br>
                                    <small id="sisaBobotPreview" class="font-weight-bold text-info">Menghitung preview sisa bobot...</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="satuan" class="col-sm-3 col-form-label font-weight-bold">Satuan</label>
                            <div class="col-sm-9">
                                <input type="text" class="form-control" id="satuan" name="satuan" value="<?= old('satuan') ?>" placeholder="Misal: Rp, Km, Liter, Label (kualitatif)">
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="keterangan" class="col-sm-3 col-form-label font-weight-bold">Keterangan</label>
                            <div class="col-sm-9">
                                <textarea class="form-control" id="keterangan" name="keterangan" rows="2"><?= old('keterangan') ?></textarea>
                            </div>
                        </div>
                        
                        <div class="form-group row">
                            <label for="urutan" class="col-sm-3 col-form-label font-weight-bold">Urutan Tampil</label>
                            <div class="col-sm-9">
                                <input type="number" class="form-control" id="urutan" name="urutan" value="<?= old('urutan') ?>" placeholder="0">
                            </div>
                        </div>

                        <hr class="mt-4 mb-4">
                        <div class="d-flex justify-content-end">
                            <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm mr-2">Batal</a>
                            <button type="submit" class="btn btn-indigo shadow-sm px-4">Simpan Kriteria</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const totalExisting = <?= $totalBobot ?>;
    const bobotInput = document.getElementById('bobot');
    const sisaPreview = document.getElementById('sisaBobotPreview');

    bobotInput.addEventListener('input', function() {
        let val = parseFloat(this.value);
        if(isNaN(val)) val = 0;
        let sisa = 1.0000 - (totalExisting + val);
        
        sisaPreview.innerText = "Total Jika Ditambah: " + (totalExisting + val).toFixed(4) + " (Sisa ruang max 1.0000: " + sisa.toFixed(4) + ")";
        
        if(sisa < 0) {
            sisaPreview.className = "font-weight-bold text-danger";
            sisaPreview.innerText += " - OVERLOAD!";
        } else {
            sisaPreview.className = "font-weight-bold text-success";
        }
    });
</script>
<?= $this->endSection() ?>
