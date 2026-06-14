<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .badge-indigo { background-color: #fef3c7; color: #b45309; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    dl.row dt { color: #6c757d; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
    dl.row dd { font-weight: 500; color: #1f2937; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 font-weight-bold text-dark">
            <?= esc($beras['nama_beras']) ?> 
            <span class="badge badge-indigo ml-2 align-middle" style="font-size: 0.6em;"><?= esc($beras['jenis_beras']) ?></span>
        </h4>
        <a href="<?= base_url('beras') ?>" class="btn btn-light shadow-sm" style="border-radius: 8px;"><i class="fas fa-arrow-left mr-1"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body p-4">
                    <div class="text-center mb-4 p-3 bg-light" style="border-radius: 8px;">
                        <?php if(!empty($beras['gambar'])): ?>
                            <img src="<?= base_url('uploads/beras/'.$beras['gambar']) ?>" alt="Foto Beras" class="img-fluid" style="height: 180px; object-fit: contain;">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center flex-column text-muted" style="height: 180px;">
                                <i class="fas fa-box fa-4x mb-2"></i>
                                <small>Tidak ada foto</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <dl class="row mb-0">
                        <dt class="col-sm-5 mb-2">Kode</dt>
                        <dd class="col-sm-7 mb-2"><span class="badge badge-secondary"><?= esc($beras['kode_beras']) ?></span></dd>
                        
                        <dt class="col-sm-5 mb-2">Jenis</dt>
                        <dd class="col-sm-7 mb-2"><?= esc($beras['jenis_beras']) ?></dd>
                        
                        <dt class="col-sm-5 mb-2">Produsen</dt>
                        <dd class="col-sm-7 mb-2"><?= esc($beras['produsen'] ?: '-') ?></dd>
                        
                        <dt class="col-sm-5 mb-2">Kemasan</dt>
                        <dd class="col-sm-7 mb-2"><?= esc($beras['kemasan']) ?></dd>
                        
                        <dt class="col-sm-5 mb-2">Harga</dt>
                        <dd class="col-sm-7 mb-2 text-success font-weight-bold">Rp <?= number_format($beras['harga_per_kg'], 0, ',', '.') ?></dd>
                    </dl>
                    
                    <hr class="my-3">
                    <dt class="text-muted mb-1" style="font-size: 0.85rem; text-transform: uppercase;">Deskripsi</dt>
                    <p class="small text-dark text-justify mb-0"><?= esc($beras['deskripsi'] ?: 'Tidak ada deskripsi.') ?></p>
                </div>
                <div class="card-footer bg-white border-top-0 pt-0 pb-4 px-4 d-flex">
                    <a href="<?= base_url('beras/edit/'.$beras['id']) ?>" class="btn btn-warning text-white flex-fill mr-2" style="border-radius: 8px; font-weight: 500;">
                        <i class="fas fa-edit mr-1"></i> Edit Data
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold"><i class="fas fa-tasks text-indigo mr-2"></i> Nilai Kriteria Matriks</h5>
                    <a href="<?= base_url('beras/penilaian/'.$beras['id']) ?>" class="btn btn-success btn-sm shadow-sm" style="border-radius: 6px;">
                        <i class="fas fa-clipboard-check mr-1"></i> Input Nilai
                    </a>
                </div>
                <div class="card-body">
                    
                    <?php if (empty($penilaian)): ?>
                        <div class="alert alert-warning border-0 shadow-sm d-flex align-items-center" style="border-radius: 8px;">
                            <i class="fas fa-exclamation-triangle fa-2x mr-3 text-warning"></i>
                            <div>
                                <strong>Beras ini belum dinilai!</strong><br>
                                <span class="small">Sistem SPK tidak dapat memproses alternatif ini sampai semua kriteria terisi. Silakan klik tombol "Input Nilai".</span>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle border">
                                <thead class="bg-light text-uppercase text-muted" style="font-size: 0.8rem;">
                                    <tr>
                                        <th>Kriteria</th>
                                        <th>Sifat</th>
                                        <th class="text-center">Nilai Asli (Input)</th>
                                        <th class="text-center">Nilai Konversi SPK</th>
                                        <th class="text-center">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($kriteria as $k): ?>
                                        <?php 
                                            // Mencari nilai yang tersimpan untuk kriteria ini
                                            $nilaiAsli = '-';
                                            $nilaiKonversi = '-';
                                            $status = '<span class="badge badge-danger">Kosong</span>';
                                            
                                            foreach($penilaian as $p) {
                                                if($p['kode_kriteria'] == $k['kode_kriteria']) {
                                                    $nilaiAsli = is_numeric($p['nilai_asli']) && fmod($p['nilai_asli'], 1) !== 0.0 ? $p['nilai_asli'] : number_format($p['nilai_asli'], 0, ',', '.');
                                                    if (!is_numeric($p['nilai_asli'])) $nilaiAsli = $p['nilai_asli']; // jika string

                                                    $nilaiKonversi = number_format($p['nilai_konversi'], 4);
                                                    $status = '<span class="badge badge-success"><i class="fas fa-check"></i> Terisi</span>';
                                                    break;
                                                }
                                            }
                                        ?>
                                        <tr>
                                            <td class="font-weight-bold">
                                                <span class="text-indigo mr-1">[<?= $k['kode_kriteria'] ?>]</span> <?= $k['nama_kriteria'] ?>
                                            </td>
                                            <td>
                                                <?php if($k['jenis'] == 'benefit'): ?>
                                                    <span class="badge badge-success">Benefit</span>
                                                <?php else: ?>
                                                    <span class="badge badge-warning text-dark">Cost</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center font-weight-bold text-secondary"><?= esc($nilaiAsli) ?> <?= esc($k['satuan']) ?></td>
                                            <td class="text-center"><span class="badge badge-indigo" style="font-size: 0.9em; padding: 6px 10px;"><?= $nilaiKonversi ?></span></td>
                                            <td class="text-center"><?= $status ?></td>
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