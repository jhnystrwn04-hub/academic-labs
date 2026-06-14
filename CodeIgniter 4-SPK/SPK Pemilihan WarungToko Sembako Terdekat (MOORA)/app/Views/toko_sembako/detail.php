<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .card { border-radius: 12px; border: none; }
    .btn { border-radius: 8px; }
    .text-indigo { color: #4f46e5; }
    .badge-indigo { background-color: #4f46e5; color: #fff; }
    .table-responsive { border-radius: 12px; overflow: hidden; }
</style>

<?php $baseData = $toko[0]; ?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="m-0 font-weight-bold text-dark"><?= esc($baseData['nama_toko']) ?></h4>
            <span class="badge badge-indigo mt-1 px-3 py-1 border-0 shadow-sm"><i class="fas fa-store"></i> Toko Sembako</span>
        </div>
        <a href="<?= base_url('toko_sembako') ?>" class="btn btn-light shadow-sm border"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-info-circle"></i> Info Detail</h6>
                </div>
                <div class="bg-light p-3 text-center" style="border-radius: 0;">
                    <?php if (!empty($baseData['foto'])): ?>
                        <img src="<?= base_url('uploads/toko_sembako/' . esc($baseData['foto'])) ?>"
                             alt="Foto Toko" class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: cover;">
                    <?php else: ?>
                        <div class="d-flex align-items-center justify-content-center bg-white shadow-sm" style="height: 180px; border-radius: 8px; border: 1px dashed #ccc;">
                            <div class="text-center text-muted">
                                <i class="fas fa-store" style="font-size: 3.5rem; opacity: 0.2;"></i>
                                <small class="d-block mt-2">Belum ada foto</small>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted font-weight-normal text-sm">Kode</dt>
                        <dd class="col-sm-8 font-weight-bold"><?= esc($baseData['kode_toko']) ?></dd>
                        
                        <dt class="col-sm-4 text-muted font-weight-normal text-sm">Kontak</dt>
                        <dd class="col-sm-8"><?= esc($baseData['kontak'] ?: '-') ?></dd>
                        
                        <dt class="col-sm-4 text-muted font-weight-normal text-sm">Jam Operasi</dt>
                        <dd class="col-sm-8"><?= esc($baseData['jam_operasional'] ?: '-') ?></dd>

                        <dt class="col-sm-4 text-muted font-weight-normal text-sm">Alamat</dt>
                        <dd class="col-sm-8"><?= esc($baseData['alamat']) ?></dd>
                        
                        <dt class="col-sm-4 text-muted font-weight-normal text-sm">Deskripsi</dt>
                        <dd class="col-sm-8"><small><?= esc($baseData['deskripsi'] ?: '-') ?></small></dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-star"></i> Nilai Kriteria Penilaian</h6>
                    <div>
                        <a href="<?= base_url('toko_sembako/edit/' . $baseData['id']) ?>" class="btn btn-warning btn-sm shadow-sm text-white"><i class="fas fa-edit"></i> Edit Info</a>
                        <a href="<?= base_url('toko_sembako/penilaian/' . $baseData['id']) ?>" class="btn btn-success btn-sm shadow-sm"><i class="fas fa-clipboard-check"></i> Input / Ubah Nilai</a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($baseData['kode_kriteria'])): ?>
                        <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 8px;">
                            <i class="fas fa-exclamation-triangle"></i> Toko ini belum dinilai untuk SPK. Silakan klik tombol <strong>Input / Ubah Nilai</strong>.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive shadow-sm border-0">
                            <table class="table table-hover table-striped m-0">
                                <thead class="bg-indigo text-white">
                                    <tr>
                                        <th width="15%">Kode</th>
                                        <th width="40%">Nama Kriteria</th>
                                        <th width="20%">Nilai Asli</th>
                                        <th width="25%">Hasil Konversi (Bobot)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($toko as $row): ?>
                                        <tr>
                                            <td class="font-weight-bold align-middle"><?= esc($row['kode_kriteria']) ?></td>
                                            <td class="align-middle">
                                                <?= esc($row['nama_kriteria']) ?>
                                                <br><small class="text-<?= ($row['jenis'] == 'benefit') ? 'success' : 'warning' ?> font-weight-bold">[<?= ucfirst(esc($row['jenis'])) ?>]</small>
                                            </td>
                                            <td class="align-middle"><strong><?= esc($row['nilai_asli']) ?></strong></td>
                                            <td class="align-middle"><span class="badge badge-success px-3 py-2" style="font-size: 14px;"><?= number_format($row['nilai_konversi'], 4) ?></span></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
