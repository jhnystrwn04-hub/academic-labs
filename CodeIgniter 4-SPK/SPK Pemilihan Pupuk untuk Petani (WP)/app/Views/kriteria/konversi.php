<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm" style="border-radius: 12px; position: sticky; top: 80px;">
            <div class="card-body text-center pt-4">
                <span class="badge badge-indigo p-3 mb-3" style="font-size: 1.5rem; border-radius: 12px;"><?= esc($kriteria['kode_kriteria']) ?></span>
                <h5 class="font-weight-bold text-dark"><?= esc($kriteria['nama_kriteria']) ?></h5>
                <hr>
                <div class="d-flex justify-content-between px-2 mb-2">
                    <span class="text-muted">Jenis Atribut</span>
                    <span class="badge <?= $kriteria['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= strtoupper($kriteria['jenis']) ?></span>
                </div>
                <div class="d-flex justify-content-between px-2 mb-2">
                    <span class="text-muted">Bobot Kriteria</span>
                    <span class="font-weight-bold"><?= number_format($kriteria['bobot'], 4) ?></span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="alert alert-indigo border-0 shadow-sm" style="border-radius: 8px;">
            <i class="fa fa-info-circle mr-2"></i> Aturan konversi digunakan untuk mengubah <strong>nilai asli/kategori (fuzzy)</strong> menjadi nilai <strong>angka/skalar (crisp)</strong> yang akan dikalkulasi sistem.
        </div>

        <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
            <div class="card-header bg-white border-0 pt-4">
                <h6 class="font-weight-bold text-indigo mb-0">Daftar Konversi</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center">
                        <thead class="bg-light">
                            <tr>
                                <th>Label (Teks Tampilan)</th>
                                <th>Nilai Range (Min)</th>
                                <th>Nilai Range (Max)</th>
                                <th class="text-indigo">Nilai Konversi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($konversi)): ?>
                                <tr><td colspan="5" class="text-muted">Belum ada aturan konversi. Sistem akan membaca nilai asli secara numerik.</td></tr>
                            <?php endif; ?>
                            <?php foreach ($konversi as $k): ?>
                            <tr>
                                <td class="text-left"><?= esc($k['label']) ?></td>
                                <td><?= $k['nilai_min'] ?? '-' ?></td>
                                <td><?= $k['nilai_max'] ?? '-' ?></td>
                                <td class="font-weight-bold"><?= number_format($k['nilai_konversi'], 4) ?></td>
                                <td>
                                    <form action="<?= base_url('kriteria/konversi/delete/'.$k['id']) ?>" method="post" class="d-inline" id="form-hapus-<?= $k['id'] ?>">
                                        <button type="submit" class="btn btn-danger btn-sm rounded-circle" onclick="confirmSwal(event, 'hapus-<?= $k['id'] ?>', 'Hapus konversi ini?')" title="Hapus"><i class="fa fa-times"></i></button>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm" style="border-radius: 12px; background: #f8f9fa;">
            <div class="card-body">
                <h6 class="font-weight-bold text-dark mb-3">Tambah Baris Konversi Baru</h6>
                <form action="<?= base_url('kriteria/konversi/store/'.$kriteria['id']) ?>" method="post">
                    <div class="row">
                        <div class="col-md-3">
                            <label class="small text-muted mb-1">Label</label>
                            <input type="text" name="label" class="form-control border-0 shadow-sm" placeholder="110 Hari" required style="border-radius: 8px;">
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted mb-1">Min (Opsional)</label>
                            <input type="number" step="any" name="nilai_min" class="form-control border-0 shadow-sm" placeholder="110" style="border-radius: 8px;">
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted mb-1">Max (Opsional)</label>
                            <input type="number" step="any" name="nilai_max" class="form-control border-0 shadow-sm" placeholder="110" style="border-radius: 8px;">
                        </div>
                        <div class="col-md-3">
                            <label class="small text-muted mb-1 font-weight-bold text-indigo">Nilai Konversi</label>
                            <input type="number" step="any" name="nilai_konversi" class="form-control border-0 shadow-sm font-weight-bold text-indigo" placeholder="1-5" required style="border-radius: 8px;">
                        </div>
                    </div>
                    <div class="mt-3 text-right">
                        <button type="submit" class="btn btn-indigo px-4" style="border-radius: 8px;">➕ Tambah Baris</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>