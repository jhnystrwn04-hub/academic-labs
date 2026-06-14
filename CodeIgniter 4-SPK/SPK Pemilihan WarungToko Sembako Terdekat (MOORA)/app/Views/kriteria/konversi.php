<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .card { border-radius: 12px; border: none; }
    .form-control { border-radius: 8px; border: none; background-color: #f8f9fa; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075) !important; padding: 10px 15px; }
    .btn { border-radius: 8px; }
    .text-indigo { color: #4f46e5; }
    .bg-indigo { background-color: #4f46e5; color: #fff; }
    .table-responsive { border-radius: 12px; overflow: hidden; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="m-0 font-weight-bold text-dark">Data Konversi Kriteria</h4>
        </div>
        <a href="<?= base_url('kriteria') ?>" class="btn btn-light shadow-sm border"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="card shadow-sm mb-4 border-left-indigo" style="border-left: 4px solid #4f46e5;">
        <div class="card-body py-3 d-flex justify-content-between align-items-center bg-light" style="border-radius: 0 12px 12px 0;">
            <div>
                <span class="badge badge-indigo px-3 py-2 mr-2 mb-2 mb-md-0" style="font-size: 1rem;"><?= esc($kriteria['kode_kriteria']) ?></span>
                <span class="font-weight-bold text-dark" style="font-size: 1.2rem;"><?= esc($kriteria['nama_kriteria']) ?></span>
            </div>
            <div>
                <span class="badge <?= ($kriteria['jenis'] == 'benefit') ? 'badge-success' : 'badge-warning text-dark' ?> px-3 py-2 mr-1">
                    <?= ucfirst(esc($kriteria['jenis'])) ?>
                </span>
                <span class="badge badge-dark px-3 py-2">Bobot: <?= number_format($kriteria['bobot'], 4) ?></span>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-list-ol"></i> Aturan Konversi</h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info border-0 shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-info-circle"></i> Aturan konversi digunakan untuk mengubah input kualitatif (teks) atau *range* angka menjadi nilai desimal yang seragam untuk dihitung oleh algoritma.
                    </div>

                    <?php if (session()->getFlashdata('success')) : ?>
                        <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive shadow-sm border-0 mt-3">
                        <table class="table table-hover table-striped m-0">
                            <thead class="bg-indigo text-white">
                                <tr>
                                    <th width="35%">Label Keterangan</th>
                                    <th width="15%" class="text-center">Min</th>
                                    <th width="15%" class="text-center">Max</th>
                                    <th width="25%" class="text-center">Nilai Konversi</th>
                                    <th width="10%" class="text-center"><i class="fas fa-cog"></i></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($konversi)): ?>
                                    <tr><td colspan="5" class="text-center py-4">Belum ada aturan konversi.</td></tr>
                                <?php else: ?>
                                    <?php foreach ($konversi as $kv): ?>
                                        <tr>
                                            <td class="align-middle font-weight-bold"><?= esc($kv['label']) ?></td>
                                            <td class="text-center align-middle"><?= $kv['nilai_min'] !== null ? esc($kv['nilai_min']) : '<span class="text-muted">~</span>' ?></td>
                                            <td class="text-center align-middle"><?= $kv['nilai_max'] !== null ? esc($kv['nilai_max']) : '<span class="text-muted">~</span>' ?></td>
                                            <td class="text-center align-middle">
                                                <span class="badge badge-success px-3 py-2" style="font-size: 14px;"><?= number_format($kv['nilai_konversi'], 4) ?></span>
                                            </td>
                                            <td class="text-center align-middle">
                                                <form action="<?= base_url('kriteria/konversi/delete/' . $kv['id']) ?>" method="post" onsubmit="return confirm('Hapus baris konversi ini?')">
                                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus"><i class="fas fa-times"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100 bg-light border-0">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-plus"></i> Tambah Konversi Baru</h6>
                </div>
                <div class="card-body">
                    
                    <?php if (session()->getFlashdata('error')) : ?>
                        <div class="alert alert-danger border-0 shadow-sm p-2" style="border-radius: 8px;">
                            <small><?= session()->getFlashdata('error') ?></small>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('kriteria/konversi/store/' . $kriteria['id']) ?>" method="POST">
                        <div class="form-group mb-3">
                            <label class="font-weight-bold text-sm">Label <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" name="label" placeholder="Misal: Sangat Baik / Rp 1jt - 5jt" required>
                        </div>
                        
                        <div class="row">
                            <div class="col-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-sm">Nilai Min</label>
                                    <input type="number" class="form-control form-control-sm" name="nilai_min" step="any" placeholder="(Opsional)">
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="form-group mb-3">
                                    <label class="font-weight-bold text-sm">Nilai Max</label>
                                    <input type="number" class="form-control form-control-sm" name="nilai_max" step="any" placeholder="(Opsional)">
                                </div>
                            </div>
                        </div>
                        <small class="text-muted d-block mb-3" style="margin-top:-10px;"><em>*Kosongkan Min/Max jika tipe kualitatif (teks).</em></small>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-sm">Nilai Konversi <span class="text-danger">*</span></label>
                            <input type="number" class="form-control border border-success" style="border-width: 2px !important;" name="nilai_konversi" step="0.0001" placeholder="Misal: 1, 2, 3, atau 0.8" required>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-sm">Keterangan</label>
                            <input type="text" class="form-control form-control-sm" name="keterangan" placeholder="Catatan opsional">
                        </div>

                        <button type="submit" class="btn btn-indigo btn-block shadow-sm"><i class="fas fa-plus"></i> Tambah</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
