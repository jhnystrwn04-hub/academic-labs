<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .form-control, .custom-select { border: 0; background-color: #f8fafc; box-shadow: 0 1px 2px rgba(0,0,0,0.05) inset; border-radius: 8px; }
    .form-control:focus, .custom-select:focus { background-color: #fff; border: 1px solid #c7d2fe; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h4 class="mb-0 font-weight-bold text-dark">Tambah Kriteria Baru</h4>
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

                    <div class="alert alert-info border-0 shadow-sm" style="border-radius: 8px;">
                        Total Bobot saat ini di database: <strong><?= number_format($totalBobot, 4) ?></strong>
                    </div>

                    <form action="<?= base_url('kriteria/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-4 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Kode Kriteria <span class="text-danger">*</span></label>
                                <input type="text" name="kode_kriteria" class="form-control text-uppercase" placeholder="Contoh: C1" value="<?= old('kode_kriteria') ?>" required>
                            </div>
                            <div class="col-md-8 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Nama Kriteria <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kriteria" class="form-control" value="<?= old('nama_kriteria') ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Jenis Sifat <span class="text-danger">*</span></label>
                                <select name="jenis" class="custom-select form-control" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="benefit" <?= old('jenis') == 'benefit' ? 'selected' : '' ?>>Benefit (Semakin Besar Semakin Baik)</option>
                                    <option value="cost" <?= old('jenis') == 'cost' ? 'selected' : '' ?>>Cost (Semakin Kecil Semakin Baik)</option>
                                </select>
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Nilai Bobot (W) <span class="text-danger">*</span></label>
                                <input type="number" name="bobot" id="inputBobot" class="form-control font-weight-bold text-indigo" step="0.0001" min="0" max="1" value="<?= old('bobot') ?>" required>
                                <small class="text-muted d-block mt-1">Sisa bobot ideal tersedia: <strong id="sisaBobot">0.0000</strong></small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Satuan (Opsional)</label>
                                <input type="text" name="satuan" class="form-control" placeholder="Contoh: Rupiah, Persen, Kategori" value="<?= old('satuan') ?>">
                            </div>
                            <div class="col-md-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Urutan Tampil</label>
                                <input type="number" name="urutan" class="form-control" value="<?= old('urutan', 0) ?>">
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-muted small">Keterangan / Penjelasan Singkat</label>
                            <textarea name="keterangan" class="form-control" rows="2"><?= old('keterangan') ?></textarea>
                        </div>

                        <div class="d-flex justify-content-end border-top pt-4">
                            <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px;">Batal</a>
                            <button type="submit" class="btn btn-indigo shadow-sm px-4">Simpan Kriteria</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
    const existingTotal = <?= (float) $totalBobot ?>;
    const inputBobot = document.getElementById('inputBobot');
    const sisaBobotDisp = document.getElementById('sisaBobot');

    function updateSisa() {
        let val = parseFloat(inputBobot.value) || 0;
        let sisa = 1.0 - existingTotal - val;
        sisaBobotDisp.textContent = sisa.toFixed(4);
        if(sisa < 0) sisaBobotDisp.className = 'text-danger font-weight-bold';
        else sisaBobotDisp.className = 'text-success font-weight-bold';
    }

    inputBobot.addEventListener('input', updateSisa);
    updateSisa(); // initial call
    
    document.querySelector('form').addEventListener('submit', function(e) {
        let val = parseFloat(inputBobot.value) || 0;
        let newTotal = existingTotal + val;
        // Gunakan toleransi float agar 1.0000 dianggap valid (misal 1.0001 ditolak)
        if (newTotal > 1.0001) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Bobot Berlebih!',
                text: 'Total bobot melebihi 1.0000! Maksimal yang bisa ditambahkan: ' + (1.0000 - existingTotal).toFixed(4),
                confirmButtonColor: '#d97706',
            });
        }
    });
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>