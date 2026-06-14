<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: 0; }
    .badge-indigo { background-color: #e0e7ff; color: #4f46e5; font-weight: 600; border-radius: 6px; }
</style>

<div class="container-fluid py-4">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-custom shadow-sm mb-4">
                <div class="p-4 text-center bg-light" style="border-top-left-radius: 12px; border-top-right-radius: 12px; border-bottom: 1px solid #e2e8f0;">
                    <div class="bg-white d-inline-flex align-items-center justify-content-center mb-3 shadow-sm overflow-hidden" style="width: 140px; height: 140px; border-radius: 50%;">
                        <?php if(!empty($minyak['gambar']) && file_exists(FCPATH . 'uploads/alternatif/' . $minyak['gambar'])): ?>
                            <img src="<?= base_url('uploads/alternatif/' . $minyak['gambar']) ?>" alt="Gambar" style="width:100%; height:100%; object-fit:cover;">
                        <?php else: ?>
                            <i class="fas fa-tint fa-4x text-primary"></i>
                        <?php endif; ?>
                    </div>
                    <h5 class="font-weight-bold text-dark mb-1"><?= esc($minyak['nama_minyak']) ?></h5>
                    <span class="badge badge-indigo py-1 px-3"><?= esc($minyak['kode_minyak']) ?></span>
                </div>
                <div class="card-body">
                    <h6 class="font-weight-bold text-dark border-bottom pb-2 mb-2">Informasi Produk</h6>
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">Nama Merek</dt>
                        <dd class="col-sm-8 font-weight-bold text-dark"><?= esc($minyak['nama_minyak']) ?></dd>

                        <dt class="col-sm-4 text-muted">Kode</dt>
                        <dd class="col-sm-8 font-weight-bold text-indigo"><?= esc($minyak['kode_minyak']) ?></dd>

                        <dt class="col-sm-4 text-muted">Keterangan</dt>
                        <dd class="col-sm-8 text-secondary"><?= esc($minyak['deskripsi']) ?></dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card card-custom shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 font-weight-bold text-dark"><i class="fas fa-list-alt text-indigo mr-2"></i>Matriks Nilai Penilaian Kriteria</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($penilaian)) : ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Kriteria</th>
                                        <th>Jenis</th>
                                        <th>Nilai Asli</th>
                                        <th>Nilai Konversi (SAW)</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($penilaian as $p) : ?>
                                        <tr>
                                            <td class="font-weight-bold text-indigo"><?= esc($p['kode_kriteria']) ?></td>
                                            <td class="text-dark font-weight-bold"><?= esc($p['nama_kriteria']) ?></td>
                                            <td>
                                                <span class="badge badge-<?= ($p['jenis'] == 'benefit') ? 'success' : 'warning' ?> py-1 px-2 text-capitalize">
                                                    <?= esc($p['jenis']) ?>
                                                </span>
                                            </td>
                                            <td class="font-weight-bold text-dark"><?= esc($p['nilai_asli']) ?> <small class="text-muted"><?= esc($p['satuan'] ?? '') ?></small></td>
                                            <td class="text-primary font-weight-bold"><?= number_format((float)$p['nilai_konversi'], 4) ?></td>
                                            <td class="text-center">
                                                <span class="badge badge-pill badge-success"><i class="fas fa-check-circle mr-1"></i> Terbaca</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div class="alert alert-warning py-4 text-center border-0 mb-0" style="border-radius: 8px;">
                            <i class="fas fa-exclamation-triangle fa-2x mb-2 d-block text-warning"></i>
                            <h6 class="font-weight-bold">Belum Ada Penilaian Terdaftar!</h6>
                            <p class="small text-muted mb-3">Merek ini belum memiliki rekaman nilai penilaian kriteria di database.</p>
                            <a href="<?= base_url('minyak-goreng/penilaian/' . $minyak['id']) ?>" class="btn btn-warning btn-sm text-white font-weight-bold px-3">
                                <i class="fas fa-plus mr-1"></i> Input Nilai Sekarang
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <div class="d-flex justify-content-end align-items-center mt-3">
                <a href="<?= base_url('minyak-goreng') ?>" class="btn btn-light text-muted font-weight-bold mr-2 shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke List
                </a>
                <a href="<?= base_url('minyak-goreng/edit/' . $minyak['id']) ?>" class="btn btn-warning text-white font-weight-bold mr-2 shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-edit mr-1"></i> Edit Merek
                </a>
                <a href="<?= base_url('minyak-goreng/penilaian/' . $minyak['id']) ?>" class="btn btn-indigo font-weight-bold shadow-sm">
                    <i class="fas fa-clipboard-check mr-1"></i> Mengatur Nilai
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>