<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .form-control { border: 0; background-color: #f8fafc; box-shadow: 0 1px 2px rgba(0,0,0,0.05) inset; border-radius: 8px; }
    .form-control:focus { background-color: #fff; border: 1px solid #c7d2fe; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
</style>

<div class="container-fluid py-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 font-weight-bold text-dark">Manajemen Konversi Kriteria</h4>
        <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm" style="border-radius: 8px;"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <div class="card card-custom mb-4 border-left" style="border-left-width: 5px !important; border-left-color: #d97706 !important;">
        <div class="card-body py-3 d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <span class="badge" style="background-color: #fef3c7; color: #b45309; font-size: 1rem;"><?= esc($kriteria['kode_kriteria']) ?></span>
                <strong class="h5 ml-2 mb-0 text-dark"><?= esc($kriteria['nama_kriteria']) ?></strong>
            </div>
            <div class="mt-2 mt-md-0 d-flex align-items-center" style="gap: 10px;">
                <?php if($kriteria['jenis'] == 'benefit'): ?>
                    <span class="badge badge-success px-3 py-2" style="font-size: 0.9rem;">Sifat: Benefit</span>
                <?php else: ?>
                    <span class="badge badge-warning text-dark px-3 py-2" style="font-size: 0.9rem;">Sifat: Cost</span>
                <?php endif; ?>
                <span class="badge badge-secondary px-3 py-2" style="font-size: 0.9rem;">Bobot: <?= floatval($kriteria['bobot']) ?></span>
            </div>
        </div>
    </div>

    <?php if (session()->has('errors')) : ?>
        <div class="alert alert-danger" style="border-radius: 8px;">
            <ul class="mb-0">
                <?php foreach (session('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach ?>
            </ul>
        </div>
    <?php endif ?>
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-7 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="mb-0 font-weight-bold text-dark">Daftar Aturan Konversi</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info border-0 shadow-sm py-2 px-3" style="border-radius: 8px; font-size: 0.85rem;">
                        <i class="fas fa-info-circle mr-1"></i> Aturan konversi digunakan untuk mengubah nilai asli (input user) menjadi nilai numerik terstandar sebelum diproses SPK.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center align-middle">
                            <thead class="bg-light text-muted" style="font-size: 0.85rem;">
                                <tr>
                                    <th class="text-left">Label Kategori</th>
                                    <th>Range Min</th>
                                    <th>Range Max</th>
                                    <th class="text-indigo">Nilai Konversi</th>
                                    <th width="10%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($konversi as $k): ?>
                                    <tr>
                                        <td class="text-left font-weight-bold text-dark"><?= esc($k['label']) ?></td>
                                        <td><?= $k['nilai_min'] !== null ? number_format($k['nilai_min'], 0, ',', '.') : '<em class="text-muted">N/A</em>' ?></td>
                                        <td><?= $k['nilai_max'] !== null ? number_format($k['nilai_max'], 0, ',', '.') : '<em class="text-muted">N/A</em>' ?></td>
                                        <td class="font-weight-bold text-indigo" style="font-size: 1.1rem;"><?= number_format($k['nilai_konversi'], 4) ?></td>
                                        <td>
                                            <form action="<?= base_url('kriteria/konversi/delete/' . $k['id']) ?>" method="POST" onsubmit="return confirm('Hapus baris konversi ini?')">
                                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle" style="width: 32px; height: 32px; padding: 0;">
                                                    <i class="fas fa-trash" style="font-size: 12px;"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if(empty($konversi)): ?>
                                    <tr>
                                        <td colspan="5" class="py-4 text-muted">Belum ada aturan konversi. Sistem akan menggunakan nilai asli secara langsung.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-5 mb-4">
            <div class="card card-custom h-100 bg-light border">
                <div class="card-header bg-transparent border-bottom-0 pt-4 pb-2">
                    <h5 class="mb-0 font-weight-bold text-dark">Tambah Baris Baru</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('kriteria/konversi/store/' . $kriteria['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-muted small">Label Kategori <span class="text-danger">*</span></label>
                            <input type="text" name="label" class="form-control" placeholder="Contoh: Sangat Baik, Mahal" required>
                        </div>

                        <div class="row">
                            <div class="col-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Range Minimal</label>
                                <input type="number" step="any" name="nilai_min" class="form-control" placeholder="Kosongkan jika string">
                            </div>
                            <div class="col-6 form-group mb-3">
                                <label class="font-weight-bold text-muted small">Range Maksimal</label>
                                <input type="number" step="any" name="nilai_max" class="form-control" placeholder="Kosongkan jika string">
                            </div>
                        </div>

                        <div class="form-group mb-4 border-top pt-3 mt-1">
                            <label class="font-weight-bold text-indigo small">Nilai Konversi Akhir <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" min="0" name="nilai_konversi" class="form-control font-weight-bold" placeholder="Contoh: 1.0000, 0.7500" required>
                            <small class="text-muted mt-1 d-block">Nilai ini yang akan masuk ke rumus SPK.</small>
                        </div>

                        <button type="submit" class="btn btn-indigo shadow-sm w-100">
                            <i class="fas fa-plus mr-1"></i> Tambah Aturan Konversi
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>