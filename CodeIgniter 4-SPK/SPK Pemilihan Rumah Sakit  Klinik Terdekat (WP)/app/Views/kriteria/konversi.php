<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-primer { background-color: #0ba360; color: white; border: none; }
    .btn-primer:hover { background-color: #09874f; color: white; }
    .text-primer { color: #0ba360; }
    .badge-primer { background-color: #0ba360; color: white; }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-dark mb-0">Manajemen Konversi Kriteria</h4>
        <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm border-0" style="border-radius: 8px;"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->has('errors')): ?>
        <div class="alert alert-danger shadow-sm border-0" style="border-radius: 8px;">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error): ?><li><?= esc($error) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h6 class="font-weight-bold text-muted text-uppercase mb-0"><i class="fas fa-cube text-primer mr-1"></i> Info Kriteria</h6>
                </div>
                <div class="card-body">
                    <h4 class="font-weight-bold mb-3"><?= esc($kriteria['nama_kriteria']) ?></h4>
                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent py-2">
                            <small class="text-muted font-weight-bold">Kode</small>
                            <span class="badge badge-primer" style="border-radius: 6px;"><?= esc($kriteria['kode_kriteria']) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent py-2">
                            <small class="text-muted font-weight-bold">Jenis</small>
                            <span class="badge <?= $kriteria['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>" style="border-radius: 6px;"><?= ucfirst($kriteria['jenis']) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0 bg-transparent py-2">
                            <small class="text-muted font-weight-bold">Bobot</small>
                            <span class="font-weight-bold text-dark"><?= floatval($kriteria['bobot']) ?></span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="font-weight-bold mb-0">Daftar Aturan Konversi</h5>
                </div>
                <div class="card-body pt-0">
                    <div class="alert alert-info border-0 shadow-sm mb-3 py-2" style="border-radius: 8px; font-size: 14px;">
                        <i class="fas fa-info-circle mr-1"></i> Aturan konversi digunakan untuk mengubah nilai rentang kategori menjadi angka terstandar 1-5 sesuai jurnal.
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead class="bg-light text-muted">
                                <tr>
                                    <th>Label</th>
                                    <th>Min</th>
                                    <th>Max</th>
                                    <th class="text-primer">Nilai Konversi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($konversi as $k): ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= esc($k['label']) ?></td>
                                        <td><?= $k['nilai_min'] !== null ? floatval($k['nilai_min']) : '~' ?></td>
                                        <td><?= $k['nilai_max'] !== null ? floatval($k['nilai_max']) : '~' ?></td>
                                        <td class="font-weight-bold text-primer"><?= floatval($k['nilai_konversi']) ?></td>
                                        <td class="text-center">
                                            <form action="<?= base_url('kriteria/konversi/delete/'.$k['id']) ?>" method="POST" class="d-inline form-confirm" data-text="Hapus aturan konversi ini?">
                                                <button type="submit" class="btn btn-sm btn-danger shadow-sm rounded-circle" title="Hapus"><i class="fas fa-times"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if(empty($konversi)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada aturan konversi.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0" style="border-radius: 12px; background-color: #f8fafc;">
                <div class="card-body">
                    <h6 class="font-weight-bold text-dark mb-3"><i class="fas fa-plus-circle text-primer mr-1"></i> Tambah Baris Konversi Baru</h6>
                    <form action="<?= base_url('kriteria/konversi/store/'.$kriteria['id']) ?>" method="POST">
                        <div class="row">
                            <div class="col-md-3 mb-2 form-group">
                                <label class="text-muted"><small>Label Kategori</small></label>
                                <input type="text" name="label" class="form-control bg-white shadow-sm border-0" style="border-radius: 8px;" placeholder="Tingkat 4" required>
                            </div>
                            <div class="col-md-3 mb-2 form-group">
                                <label class="text-muted"><small>Range Min</small></label>
                                <input type="number" step="any" name="nilai_min" class="form-control bg-white shadow-sm border-0" style="border-radius: 8px;" placeholder="Kosong = ~">
                            </div>
                            <div class="col-md-3 mb-2 form-group">
                                <label class="text-muted"><small>Range Max</small></label>
                                <input type="number" step="any" name="nilai_max" class="form-control bg-white shadow-sm border-0" style="border-radius: 8px;" placeholder="Kosong = ~">
                            </div>
                            <div class="col-md-3 mb-2 form-group">
                                <label class="text-primer font-weight-bold"><small>Nilai Konversi</small></label>
                                <input type="number" step="any" name="nilai_konversi" class="form-control bg-white shadow-sm border-0 font-weight-bold" style="border-radius: 8px;" required>
                            </div>
                        </div>
                        <div class="text-right mt-2">
                            <button type="submit" class="btn btn-primer shadow-sm" style="border-radius: 8px;"><i class="fas fa-plus mr-1"></i> Tambah</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>