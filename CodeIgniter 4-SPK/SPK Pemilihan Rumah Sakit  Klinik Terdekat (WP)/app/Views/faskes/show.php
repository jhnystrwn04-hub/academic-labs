<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-primer { background-color: #0ba360; color: white; border: none; border-radius: 8px;}
    .btn-primer:hover { background-color: #09874f; color: white; }
    .badge-primer { background-color: #0ba360; color: white; border-radius: 6px; padding: 6px 10px;}
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold text-dark mb-0"><?= esc($faskes['nama_faskes']) ?></h3>
            <span class="badge badge-primer mt-2"><?= esc($faskes['kode_faskes']) ?></span>
            <span class="badge badge-success mt-2"><?= esc($faskes['status_bpjs']) ?></span>
        </div>
        <div>
            <a href="<?= base_url('faskes') ?>" class="btn btn-light shadow-sm" style="border-radius: 8px;"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="<?= base_url('faskes/edit/'.$faskes['id']) ?>" class="btn btn-warning shadow-sm text-white" style="border-radius: 8px;"><i class="fas fa-edit"></i> Edit</a>
            <a href="<?= base_url('faskes/penilaian/'.$faskes['id']) ?>" class="btn btn-primer shadow-sm"><i class="fas fa-clipboard-check"></i> Input Nilai</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
                    <h5 class="font-weight-bold"><i class="fas fa-info-circle text-primer mr-2"></i> Informasi Detail</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-center align-items-center bg-light mb-4" style="height: 200px; border-radius: 12px; overflow: hidden;">
                        <?php if (!empty($faskes['gambar'])): ?>
                            <img src="<?= base_url('uploads/faskes/' . $faskes['gambar']) ?>" alt="Gambar Faskes" class="w-100 h-100" style="object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-hospital text-muted" style="font-size: 5rem;"></i>
                        <?php endif; ?>
                    </div>
                    
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted font-weight-normal">Telepon</dt>
                        <dd class="col-sm-8 font-weight-bold"><?= esc($faskes['telepon'] ?: '-') ?></dd>
                        
                        <dt class="col-sm-4 text-muted font-weight-normal">Alamat</dt>
                        <dd class="col-sm-8 font-weight-bold"><?= esc($faskes['alamat']) ?></dd>
                        
                        <dt class="col-sm-4 text-muted font-weight-normal">Koordinat</dt>
                        <dd class="col-sm-8 font-weight-bold">
                            Lat: <?= esc($faskes['latitude'] ?: '-') ?><br>
                            Lon: <?= esc($faskes['longitude'] ?: '-') ?>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                    <h5 class="font-weight-bold"><i class="fas fa-star text-warning mr-2"></i> Nilai Kriteria Tersimpan</h5>
                </div>
                <div class="card-body">
                    <?php if (empty(array_filter(array_column($penilaian_lengkap, 'nilai_asli')))): ?>
                        <div class="alert alert-warning border-0 shadow-sm" style="border-radius: 8px;">
                            <i class="fas fa-exclamation-triangle mr-2"></i> Data fasilitas kesehatan ini belum dinilai. Klik tombol <strong>Input Nilai</strong> di atas untuk melengkapi matriks keputusan.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover mt-2">
                                <thead class="text-muted">
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Kriteria</th>
                                        <th class="text-right">Nilai Asli</th>
                                        <th class="text-right">Nilai Konversi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($penilaian_lengkap as $p): ?>
                                        <tr>
                                            <td><span class="badge bg-light text-dark border"><?= esc($p['kode_kriteria']) ?></span></td>
                                            <td class="font-weight-bold"><?= esc($p['nama_kriteria']) ?></td>
                                            <td class="text-right font-weight-bold"><?= $p['nilai_asli'] !== null ? floatval($p['nilai_asli']) : '<span class="text-muted">-</span>' ?></td>
                                            <td class="text-right">
                                                <?php if($p['nilai_konversi'] !== null): ?>
                                                    <span class="badge badge-primer shadow-sm"><?= number_format($p['nilai_konversi'], 4) ?></span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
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