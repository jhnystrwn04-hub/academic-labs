<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h4 class="font-weight-bold text-dark mb-0">Tambah Kriteria Baru</h4>
                </div>
                <div class="card-body">
                    <?php if (session()->has('errors')): ?>
                        <div class="alert alert-danger shadow-sm border-0" style="border-radius: 8px;">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <div class="alert alert-light border shadow-sm mb-4" style="border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted font-weight-bold">Total Bobot Saat Ini:</span>
                            <span class="font-weight-bold text-primer" id="infoTotalExisting"><?= number_format($totalBobot, 4) ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 border-top pt-2">
                            <span class="text-muted font-weight-bold">Estimasi Total Baru:</span>
                            <span class="font-weight-bold" id="infoTotalBaru"><?= number_format($totalBobot, 4) ?></span>
                        </div>
                    </div>

                    <form action="<?= base_url('kriteria/store') ?>" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-muted"><small>Kode Kriteria <span class="text-danger">*</span></small></label>
                                <input type="text" name="kode_kriteria" class="form-control bg-light shadow-sm border-0 text-uppercase" style="border-radius: 8px;" value="<?= old('kode_kriteria') ?>" required placeholder="C1">
                            </div>
                            <div class="col-md-8 form-group">
                                <label class="font-weight-bold text-muted"><small>Nama Kriteria <span class="text-danger">*</span></small></label>
                                <input type="text" name="nama_kriteria" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('nama_kriteria') ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Bobot Awal <span class="text-danger">*</span></small></label>
                                <input type="number" step="0.0001" min="0" max="1" name="bobot" id="inputBobot" class="form-control bg-light shadow-sm border-0 font-weight-bold text-primer" style="border-radius: 8px;" value="<?= old('bobot', '0.0000') ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Jenis Kriteria <span class="text-danger">*</span></small></label>
                                <select name="jenis" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" required>
                                    <option value="benefit" <?= old('jenis') == 'benefit' ? 'selected' : '' ?>>Benefit (Semakin besar semakin baik)</option>
                                    <option value="cost" <?= old('jenis') == 'cost' ? 'selected' : '' ?>>Cost (Semakin kecil semakin baik)</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Satuan</small></label>
                                <input type="text" name="satuan" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('satuan') ?>" placeholder="Km, Juta, Unit, dll.">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Urutan Tampil</small></label>
                                <input type="number" name="urutan" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('urutan', '0') ?>">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-muted"><small>Keterangan (Opsional)</small></label>
                            <textarea name="keterangan" rows="2" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;"><?= old('keterangan') ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end border-top pt-3">
                            <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px;">Batal</a>
                            <button type="submit" class="btn text-white shadow-sm" style="background-color: #0ba360; border-radius: 8px;">Simpan Kriteria</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const existingTotal = <?= (float) $totalBobot ?>;
    const inputBobot = document.getElementById('inputBobot');
    const estimasiUI = document.getElementById('infoTotalBaru');

    inputBobot.addEventListener('input', function() {
        let val = parseFloat(this.value) || 0;
        let baru = existingTotal + val;
        estimasiUI.innerText = baru.toFixed(4);
        estimasiUI.className = (baru > 1.0000) ? 'font-weight-bold text-danger' : 'font-weight-bold text-success';
    });

    document.querySelector('form').addEventListener('submit', function(e) {
        let val = parseFloat(inputBobot.value) || 0;
        let baru = existingTotal + val;
        if (baru > 1.0001) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Bobot Melebihi Batas',
                text: 'Total bobot kriteria tidak boleh melebihi 1.0000. Total saat ini jika ditambah: ' + baru.toFixed(4),
                confirmButtonColor: '#0ba360'
            });
        }
    });
</script>
<?= $this->endSection() ?>