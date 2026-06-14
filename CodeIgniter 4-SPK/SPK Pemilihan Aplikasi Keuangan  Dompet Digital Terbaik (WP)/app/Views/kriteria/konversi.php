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
    
    <div class="row">
        <!-- Bagian Info Kriteria -->
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold text-indigo">Informasi Kriteria</h5>
                </div>
                <div class="card-body bg-light" style="border-radius: 0 0 12px 12px;">
                    <div class="mb-3">
                        <span class="badge badge-light border d-inline-block px-3 py-2 mb-2" style="font-size: 1rem;"><?= esc($kriteria['kode_kriteria']) ?></span>
                        <h4 class="font-weight-bold text-dark"><?= esc($kriteria['nama_kriteria']) ?></h4>
                    </div>
                    
                    <ul class="list-group" style="border-radius: 8px;">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Jenis
                            <span class="badge <?= strtolower($kriteria['jenis']) == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst($kriteria['jenis']) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Bobot
                            <span class="badge badge-secondary"><?= number_format($kriteria['bobot'], 4) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Satuan
                            <span class="font-weight-bold"><?= esc($kriteria['satuan']) ?: '-' ?></span>
                        </li>
                    </ul>

                    <div class="mt-4">
                        <a href="<?= base_url('kriteria') ?>" class="btn btn-outline-secondary w-100" style="border-radius: 8px;"><i class="fas fa-arrow-left"></i> Kembali ke Data Kriteria</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Manajemen Konversi -->
        <div class="col-md-8 mb-4">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success" style="border-radius: 8px;"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger" style="border-radius: 8px;"><?= session()->getFlashdata('error') ?></div>
            <?php endif; ?>
            <?php if(session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger" style="border-radius: 8px;">
                    <ul class="mb-0">
                    <?php foreach(session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card card-custom mb-4">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold text-dark">Daftar Aturan Konversi</h5>
                </div>
                <div class="card-body p-0">
                    <div class="alert alert-info mx-3 mt-3 border-0" style="border-radius: 8px; background-color: #e0e7ff; color: #3730a3;">
                        <i class="fas fa-info-circle"></i> Aturan konversi digunakan untuk mengubah nilai asli (inputan form) menjadi nilai numerik yang terstandar untuk dihitung di algoritma WP.
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle m-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>Label / Kategori</th>
                                    <th>Range Min</th>
                                    <th>Range Max</th>
                                    <th class="text-center">Nilai Konversi</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($konversi as $k): ?>
                                <tr>
                                    <td class="font-weight-bold"><?= esc($k['label']) ?></td>
                                    <td><?= $k['nilai_min'] !== null ? esc($k['nilai_min']) : '<span class="text-muted">~</span>' ?></td>
                                    <td><?= $k['nilai_max'] !== null ? esc($k['nilai_max']) : '<span class="text-muted">~</span>' ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-indigo px-3 py-2" style="font-size: 14px; border-radius: 8px;"><?= (float)$k['nilai_konversi'] ?></span>
                                    </td>
                                    <td class="text-center">
                                        <form action="<?= base_url('kriteria/konversi/delete/'.$k['id']) ?>" method="post" class="d-inline"
                                              data-confirm-swal
                                              data-title="Hapus Aturan Konversi?"
                                              data-text="Aturan konversi '<?= esc($k['label']) ?>' akan dihapus permanen."
                                              data-confirm-btn="Ya, Hapus!">
                                            <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 6px;"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if(empty($konversi)): ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Belum ada aturan konversi. Kriteria akan menggunakan input numerik asli.</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Form Tambah Baru -->
            <div class="card card-custom border shadow-sm">
                <div class="card-header bg-light py-3">
                    <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-plus"></i> Tambah Baris Konversi Baru</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('kriteria/konversi/store/'.$kriteria['id']) ?>" method="post">
                        <div class="row">
                            <div class="col-md-3 form-group">
                                <label class="small font-weight-bold text-muted">Label (Teks) <span class="text-danger">*</span></label>
                                <input type="text" name="label" class="form-control" required placeholder="Contoh: Sangat Baik" style="border-radius: 8px;">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="small font-weight-bold text-muted">Batas Min (Angka)</label>
                                <input type="number" step="0.01" name="nilai_min" class="form-control" placeholder="Opsional" style="border-radius: 8px;">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="small font-weight-bold text-muted">Batas Max (Angka)</label>
                                <input type="number" step="0.01" name="nilai_max" class="form-control" placeholder="Opsional" style="border-radius: 8px;">
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="small font-weight-bold text-indigo">Nilai Konversi <span class="text-danger">*</span></label>
                                <input type="number" step="0.0001" name="nilai_konversi" class="form-control font-weight-bold text-indigo" required placeholder="0.xxxx" style="border-radius: 8px;">
                            </div>
                        </div>
                        <div class="text-right mt-2">
                            <button type="submit" class="btn btn-indigo px-4" style="border-radius: 8px;"><i class="fas fa-plus mr-1"></i> Tambah</button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

