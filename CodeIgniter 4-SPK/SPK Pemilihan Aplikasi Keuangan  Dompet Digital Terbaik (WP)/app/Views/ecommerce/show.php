<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .badge-indigo { background-color: #e0e7ff; color: #4f46e5; border: 1px solid #c7d2fe; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold" style="color: #4f46e5;"><?= esc($entitas['nama_ecommerce']) ?></h5>
                    <span class="badge badge-indigo mt-1"><?= esc($entitas['kode_ecommerce']) ?></span>
                </div>
                <div class="card-body bg-light" style="border-radius: 0 0 12px 12px;">
                    <div class="text-center mb-4">
                        <div style="width: 100px; height: 100px; background: #e0e7ff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #4f46e5; font-size: 2.5rem;">
                            <i class="fas fa-store"></i>
                        </div>
                    </div>
                    <dl>
                        <dt class="text-muted small">Website</dt>
                        <dd><a href="<?= esc($entitas['url_website']) ?>" target="_blank" style="color:#4f46e5;"><?= esc($entitas['url_website']) ?: '-' ?></a></dd>
                        
                        <dt class="text-muted small">Deskripsi</dt>
                        <dd><?= esc($entitas['deskripsi']) ?: '-' ?></dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white py-3">
                    <h6 class="m-0 font-weight-bold text-dark">Data Nilai Kriteria SPK</h6>
                </div>
                <div class="card-body p-0">
                    <?php if(empty($penilaian)): ?>
                        <div class="p-4 text-center">
                            <div class="alert alert-warning mb-3" style="border-radius: 8px;">
                                <i class="fas fa-exclamation-triangle"></i> Belum ada penilaian untuk Dompet Digital ini.
                            </div>
                            <a href="<?= base_url('ecommerce/penilaian/'.$entitas['id']) ?>" class="btn text-white" style="background-color: #4f46e5; border-radius: 8px;">Input Nilai Sekarang</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover table-striped m-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Kriteria</th>
                                        <th>Jenis</th>
                                        <th class="text-center">Nilai Asli</th>
                                        <th class="text-center">Nilai Konversi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($penilaian as $p): ?>
                                    <tr>
                                        <td><span class="badge badge-light border"><?= esc($p['kode_kriteria']) ?></span></td>
                                        <td class="font-weight-bold"><?= esc($p['nama_kriteria']) ?></td>
                                        <td>
                                            <span class="badge <?= strtolower($p['jenis']) == 'benefit' ? 'badge-success' : 'badge-warning' ?>">
                                                <?= esc(ucfirst($p['jenis'])) ?>
                                            </span>
                                        </td>
                                        <td class="text-center"><?= esc($p['nilai_asli']) ?></td>
                                        <td class="text-center">
                                            <span class="badge badge-indigo px-3 py-2" style="font-size: 14px; border-radius: 8px;">
                                                <?= number_format($p['nilai_konversi'], 4) ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-white py-3 border-top-0 d-flex gap-2">
                    <a href="<?= base_url('ecommerce') ?>" class="btn btn-light" style="border-radius: 8px;">Kembali</a>
                    <a href="<?= base_url('ecommerce/edit/'.$entitas['id']) ?>" class="btn btn-warning text-dark" style="border-radius: 8px;"><i class="fas fa-edit"></i> Edit Profil</a>
                    <?php if(!empty($penilaian)): ?>
                        <a href="<?= base_url('ecommerce/penilaian/'.$entitas['id']) ?>" class="btn text-white" style="background-color: #4f46e5; border-radius: 8px;"><i class="fas fa-edit"></i> Update Nilai</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

