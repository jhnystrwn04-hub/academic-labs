<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; border: none; }
    .card-custom { border-radius: 12px; border: 0; }
</style>

<div class="container-fluid py-4">
    <div class="card card-custom shadow-sm bg-light mb-4">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <span class="badge badge-primary py-1 px-2 mr-2"><?= esc($kriteria['kode_kriteria']) ?></span>
                <h5 class="d-inline font-weight-bold text-dark m-0"><?= esc($kriteria['nama_kriteria']) ?></h5>
            </div>
            <div>
                <span class="badge badge-<?= $kriteria['jenis'] == 'benefit' ? 'success' : 'warning' ?> mr-2 py-1 px-2 text-capitalize"><?= esc($kriteria['jenis']) ?></span>
                <span class="badge badge-secondary py-1 px-2">Bobot: <?= number_format($kriteria['bobot'], 4) ?></span>
            </div>
        </div>
    </div>

    <div class="alert alert-info border-0 shadow-sm small mb-4" style="border-radius: 8px;">
        <i class="fas fa-info-circle mr-2"></i> Aturan konversi digunakan untuk mengubah nilai asli yang diklasifikasikan menjadi nilai numerik terstandar saat proses perhitungan algoritma. Kosongkan nilai Max/Min jika menggunakan <em>string matching</em> pada label.
    </div>

    <div class="card card-custom shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0"><h6 class="m-0 font-weight-bold">Daftar Aturan Konversi</h6></div>
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>Label / Kategori</th>
                        <th class="text-center">Batas Min (≥)</th>
                        <th class="text-center">Batas Max (≤)</th>
                        <th class="text-center text-primary">Nilai Konversi</th>
                        <th width="80" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($konversi)): ?>
                        <?php foreach($konversi as $k): ?>
                            <tr>
                                <td class="font-weight-bold"><?= esc($k['label']) ?></td>
                                <td class="text-center"><?= $k['nilai_min'] !== null ? number_format($k['nilai_min'], 2) : '-' ?></td>
                                <td class="text-center"><?= $k['nilai_max'] !== null ? number_format($k['nilai_max'], 2) : '-' ?></td>
                                <td class="text-center font-weight-bold text-primary"><?= number_format($k['nilai_konversi'], 4) ?></td>
                                <td class="text-center">
                                    <form action="<?= base_url('kriteria/konversi/delete/' . $k['id']) ?>" method="post" onsubmit="return confirm('Hapus baris ini?');">
                                        <?= csrf_field() ?>
                                        <button class="btn btn-sm btn-danger py-0 px-2 rounded"><i class="fas fa-times"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada aturan konversi untuk kriteria ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-white py-3 border-0"><h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-plus mr-2"></i>Tambah Baris Konversi Baru</h6></div>
        <div class="card-body bg-light" style="border-radius: 0 0 12px 12px;">
            <form action="<?= base_url('kriteria/konversi/store/' . $kriteria['id']) ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-row align-items-end">
                    <div class="col-md-3 form-group mb-md-0">
                        <label class="small font-weight-bold text-muted">Label / Kategori *</label>
                        <input type="text" name="label" class="form-control border-0 shadow-sm" required placeholder="Contoh: Sangat Baik">
                    </div>
                    <div class="col-md-2 form-group mb-md-0">
                        <label class="small font-weight-bold text-muted">Range Min</label>
                        <input type="number" step="0.01" name="nilai_min" class="form-control border-0 shadow-sm" placeholder="Opsional">
                    </div>
                    <div class="col-md-2 form-group mb-md-0">
                        <label class="small font-weight-bold text-muted">Range Max</label>
                        <input type="number" step="0.01" name="nilai_max" class="form-control border-0 shadow-sm" placeholder="Opsional">
                    </div>
                    <div class="col-md-3 form-group mb-md-0">
                        <label class="small font-weight-bold text-primary">Nilai Konversi Output *</label>
                        <input type="number" step="0.0001" name="nilai_konversi" class="form-control border-0 shadow-sm text-primary font-weight-bold" required placeholder="Contoh: 5.0000">
                    </div>
                    <div class="col-md-2 form-group mb-0">
                        <button type="submit" class="btn btn-indigo w-100 font-weight-bold shadow-sm">➕ Tambah</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>