<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<div class="container py-4">
    <div class="card shadow-sm" style="border-radius: 12px; border:0;">
        <div class="card-header bg-white py-3"><h5 class="m-0 font-weight-bold">Tambah Kriteria</h5></div>
        <div class="card-body">
            <form action="<?= base_url('kriteria/store') ?>" method="post">
                <?= csrf_field() ?>
                <div class="row">
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark small">Kode Kriteria *</label>
                        <input type="text" name="kode_kriteria" class="form-control" required placeholder="C1">
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark small">Nama Kriteria *</label>
                        <input type="text" name="nama_kriteria" class="form-control" required>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark small">Jenis Atribut *</label>
                        <select name="jenis" class="form-control" required>
                            <option value="benefit">Benefit (Keuntungan)</option>
                            <option value="cost">Cost (Biaya)</option>
                        </select>
                    </div>
                    <div class="col-md-6 form-group">
                        <label class="font-weight-bold text-dark small">Bobot Numerik *</label>
                        <input type="number" name="bobot" step="0.0001" min="0" max="1" class="form-control" required>
                        <small class="text-muted d-block mt-1">Total Bobot Sistem Saat Ini: <strong><?= number_format($totalBobot, 4) ?></strong></small>
                    </div>
                    </div>
                <button class="btn btn-indigo px-4" type="submit">Simpan Data</button>
            </form>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
    document.querySelector('form').addEventListener('submit', function(e) {
        let bobotBaru = parseFloat(document.querySelector('input[name="bobot"]').value);
        let totalSekarang = <?= $totalBobot ?>;
        let limit = 1.00005; // toleransi floating point
        if (totalSekarang + bobotBaru > limit) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Bobot Berlebih!',
                text: 'Total bobot jika ditambah kriteria ini akan melebihi 1.0000 (menjadi ' + (totalSekarang + bobotBaru).toFixed(4) + '). Silakan sesuaikan.',
                confirmButtonColor: '#4f46e5'
            });
        }
    });
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>