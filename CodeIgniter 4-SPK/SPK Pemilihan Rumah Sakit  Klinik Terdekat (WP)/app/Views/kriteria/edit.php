<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h4 class="font-weight-bold text-dark mb-0">Edit Kriteria: <?= esc($kriteria['kode_kriteria']) ?></h4>
                </div>
                <div class="card-body">
                    <?php if (session()->has('errors')): ?>
                        <div class="alert alert-danger shadow-sm border-0" style="border-radius: 8px;">
                            <ul class="mb-0">
                                <?php foreach (session('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <?php 
                        // Sisa bobot global tanpa bobot kriteria ini
                        $sisaBobotLain = (float)$totalBobot - (float)$kriteria['bobot'];
                    ?>

                    <div class="alert alert-light border shadow-sm mb-4" style="border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted font-weight-bold">Total Bobot Kriteria Lain:</span>
                            <span class="font-weight-bold text-primer"><?= number_format($sisaBobotLain, 4) ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-2 border-top pt-2">
                            <span class="text-muted font-weight-bold">Estimasi Total Akhir:</span>
                            <span class="font-weight-bold" id="infoTotalBaru"><?= number_format($totalBobot, 4) ?></span>
                        </div>
                    </div>

                    <form action="<?= base_url('kriteria/update/'.$kriteria['id']) ?>" method="POST">
                        <div class="row mb-3">
                            <div class="col-md-4 form-group">
                                <label class="font-weight-bold text-muted"><small>Kode Kriteria <span class="text-danger">*</span></small></label>
                                <input type="text" name="kode_kriteria" class="form-control bg-light shadow-sm border-0 text-uppercase" style="border-radius: 8px;" value="<?= old('kode_kriteria', $kriteria['kode_kriteria']) ?>" required>
                            </div>
                            <div class="col-md-8 form-group">
                                <label class="font-weight-bold text-muted"><small>Nama Kriteria <span class="text-danger">*</span></small></label>
                                <input type="text" name="nama_kriteria" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('nama_kriteria', $kriteria['nama_kriteria']) ?>" required>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Bobot <span class="text-danger">*</span></small></label>
                                <input type="number" step="0.0001" min="0" max="1" name="bobot" id="inputBobot" class="form-control bg-light shadow-sm border-0 font-weight-bold text-primer" style="border-radius: 8px;" value="<?= old('bobot', floatval($kriteria['bobot'])) ?>" required>
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Jenis Kriteria <span class="text-danger">*</span></small></label>
                                <select name="jenis" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" required>
                                    <option value="benefit" <?= old('jenis', $kriteria['jenis']) == 'benefit' ? 'selected' : '' ?>>Benefit</option>
                                    <option value="cost" <?= old('jenis', $kriteria['jenis']) == 'cost' ? 'selected' : '' ?>>Cost</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Satuan</small></label>
                                <input type="text" name="satuan" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('satuan', $kriteria['satuan']) ?>">
                            </div>
                            <div class="col-md-6 form-group">
                                <label class="font-weight-bold text-muted"><small>Urutan Tampil</small></label>
                                <input type="number" name="urutan" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;" value="<?= old('urutan', $kriteria['urutan']) ?>">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-muted"><small>Keterangan</small></label>
                            <textarea name="keterangan" rows="2" class="form-control bg-light shadow-sm border-0" style="border-radius: 8px;"><?= old('keterangan', $kriteria['keterangan']) ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end border-top pt-3">
                            <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px;">Batal</a>
                            <button type="submit" class="btn text-white shadow-sm" style="background-color: #0ba360; border-radius: 8px;">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    const sisaBobotLain = <?= $sisaBobotLain ?>;
    const inputBobot = document.getElementById('inputBobot');
    const estimasiUI = document.getElementById('infoTotalBaru');

    function hitungEstimasi() {
        let val = parseFloat(inputBobot.value) || 0;
        let baru = sisaBobotLain + val;
        estimasiUI.innerText = baru.toFixed(4);
        estimasiUI.className = (Math.abs(baru - 1.0) < 0.0001) ? 'font-weight-bold text-success' : 'font-weight-bold text-danger';
    }

    inputBobot.addEventListener('input', hitungEstimasi);
    hitungEstimasi(); // init on load

    document.querySelector('form').addEventListener('submit', function(e) {
        let val = parseFloat(inputBobot.value) || 0;
        let baru = sisaBobotLain + val;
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