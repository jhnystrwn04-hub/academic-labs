<?= $this->extend('layouts/main') ?>

<?= $this->section('styles') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .badge-indigo { background-color: #fef3c7; color: #b45309; border-radius: 8px; padding: 6px 12px; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .form-control { border: 0; background-color: #f8fafc; box-shadow: 0 1px 2px rgba(0,0,0,0.05) inset; border-radius: 8px; font-weight: bold; }
    .form-control:focus { background-color: #fff; border: 1px solid #c7d2fe; box-shadow: 0 0 0 3px rgba(217, 119, 6, 0.1); }
    details > summary { cursor: pointer; color: #d97706; font-weight: 600; outline: none; margin-bottom: 10px; }
    details > summary::marker { color: #9ca3af; }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12 col-md-3 mb-4">
            <div class="card card-custom position-sticky" style="top: 80px;">
                <div class="card-header bg-white border-bottom-0 pt-4 text-center">
                    <h6 class="font-weight-bold text-uppercase text-muted mb-0"><i class="fas fa-box-open text-indigo mr-1"></i> Info Beras</h6>
                </div>
                <div class="card-body p-3">
                    <div class="bg-light text-center mb-3 p-2 rounded">
                        <?php if(!empty($entitas['gambar'])): ?>
                            <img src="<?= base_url('uploads/beras/'.$entitas['gambar']) ?>" style="width: 100%; height: 160px; object-fit: contain;">
                        <?php else: ?>
                            <div class="d-flex align-items-center justify-content-center flex-column text-muted" style="height: 160px;">
                                <i class="fas fa-image fa-3x mb-2"></i>
                                <small>Tanpa Gambar</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Kode</small>
                        <small class="font-weight-bold text-indigo"><?= esc($entitas['kode_beras']) ?></small>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Nama</small>
                        <small class="font-weight-bold"><?= esc($entitas['nama_beras']) ?></small>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Jenis</small>
                        <small class="font-weight-bold"><?= esc($entitas['jenis_beras']) ?></small>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Harga</small>
                        <small class="font-weight-bold text-success">Rp <?= number_format($entitas['harga_per_kg'], 0, ',', '.') ?></small>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <small class="text-muted">Kemasan</small>
                        <small class="font-weight-bold"><?= esc($entitas['kemasan']) ?></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-9">
            <div class="card card-custom">
                <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold text-dark">Input Nilai Kriteria</h5>
                    <span class="badge badge-indigo"><?= count($kriteria) ?> Kriteria Total</span>
                </div>
                <div class="card-body bg-light rounded m-3 p-0" style="overflow: hidden;">
                    <div class="alert alert-info border-0 mb-0 rounded-0 d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x mr-3 text-info"></i>
                        <div>
                            <span class="small font-weight-bold">Petunjuk Pengisian:</span><br>
                            <span class="small">Isi kotak <strong>"Nilai Asli"</strong> sesuai dengan spesifikasi riil beras. Sistem akan mengonversinya secara otomatis menjadi nilai bobot matriks (0-1) berdasarkan tabel panduan.</span>
                        </div>
                    </div>
                </div>

                <div class="card-body pt-0">
                    <form id="formPenilaian" action="<?= base_url('beras/penilaian/save/' . $entitas['id']) ?>" method="POST">
                        <?= csrf_field() ?>

                        <?php foreach($kriteria as $k): ?>
                            <?php 
                                $kriteria_id = $k['id'];
                                $valAsli = isset($existing_penilaian[$kriteria_id]) ? $existing_penilaian[$kriteria_id]['nilai_asli'] : '';
                                $valKonversi = isset($existing_penilaian[$kriteria_id]) ? number_format($existing_penilaian[$kriteria_id]['nilai_konversi'], 4) : '—';
                                
                                // Tentukan tipe input HTML (jika konversi pakai angka min/max, gunakan input number)
                                $inputType = 'text';
                                if (!empty($k['konversi']) && $k['konversi'][0]['nilai_min'] !== null) {
                                    $inputType = 'number';
                                }
                            ?>
                            <div class="card border mb-4 shadow-sm" style="border-radius: 10px;">
                                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="badge badge-indigo mr-2 px-2 py-1"><?= $k['kode_kriteria'] ?></span>
                                        <strong class="text-dark h6 mb-0"><?= $k['nama_kriteria'] ?></strong>
                                    </div>
                                    <div class="d-flex" style="gap: 5px;">
                                        <?php if($k['jenis'] == 'benefit'): ?>
                                            <span class="badge badge-success px-2 py-1">Benefit</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning text-dark px-2 py-1">Cost</span>
                                        <?php endif; ?>
                                        <span class="badge badge-secondary px-2 py-1" title="Bobot W">W: <?= floatval($k['bobot']) ?></span>
                                    </div>
                                </div>
                                
                                <div class="card-body bg-white py-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-0 font-weight-bold text-muted small">Nilai Asli:</span>
                                                </div>
                                                <input type="<?= $inputType ?>" step="any" name="kriteria_<?= $kriteria_id ?>" class="form-control input-kriteria" value="<?= esc($valAsli) ?>" placeholder="Masukkan nilai..." required>
                                                <?php if(!empty($k['satuan'])): ?>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-light border-0 text-muted"><?= esc($k['satuan']) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-right mt-3 mt-md-0 border-left">
                                            <small class="text-muted d-block mb-1">Terakhir Dikonversi:</small>
                                            <span class="badge badge-indigo px-3 py-2" style="font-size: 1rem;" id="badge_konversi_<?= $kriteria_id ?>"><?= $valKonversi ?></span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="card-footer bg-light border-top">
                                    <details open>
                                        <summary class="small mb-2"><i class="fas fa-list-ul mr-1"></i> Tabel Panduan Konversi</summary>
                                        <?php if(!empty($k['konversi'])): ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered bg-white mb-0 text-center" style="font-size: 0.8rem;">
                                                    <thead class="bg-light text-muted">
                                                        <tr>
                                                            <th>Label</th>
                                                            <th>Range Min</th>
                                                            <th>Range Max</th>
                                                            <th class="text-indigo">Nilai Konversi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($k['konversi'] as $konv): ?>
                                                            <?php 
                                                                // Cek jika baris ini aktif (nilai pre-fill masuk ke range ini)
                                                                $isActive = false;
                                                                if ($valAsli !== '') {
                                                                    if ($konv['nilai_min'] !== null && is_numeric($valAsli)) {
                                                                        if ($valAsli >= $konv['nilai_min'] && $valAsli <= $konv['nilai_max']) $isActive = true;
                                                                    } else {
                                                                        if (strtolower(trim((string)$valAsli)) === strtolower(trim($konv['label']))) $isActive = true;
                                                                    }
                                                                }
                                                                $bgRow = $isActive ? 'style="background-color: #fef3c7; font-weight: bold;"' : '';
                                                            ?>
                                                            <tr <?= $bgRow ?>>
                                                                <td class="text-left pl-3"><?= esc($konv['label']) ?></td>
                                                                <td><?= $konv['nilai_min'] !== null ? number_format($konv['nilai_min'], 0, ',', '.') : '<em>-</em>' ?></td>
                                                                <td><?= $konv['nilai_max'] !== null ? number_format($konv['nilai_max'], 0, ',', '.') : '<em>-</em>' ?></td>
                                                                <td class="text-indigo font-weight-bold"><?= number_format($konv['nilai_konversi'], 4) ?> <?= $isActive ? '←' : '' ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php else: ?>
                                            <p class="small text-muted mb-0"><em>Kriteria ini menggunakan input nilai numerik secara langsung (tanpa tabel konversi kategorial).</em></p>
                                        <?php endif; ?>
                                    </details>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="d-flex justify-content-between mt-5 pt-3 border-top">
                            <a href="<?= base_url('beras') ?>" class="btn btn-light shadow-sm px-4" style="border-radius: 8px; font-weight: 600;">Batal</a>
                            <button type="submit" class="btn btn-indigo shadow-sm px-5" style="border-radius: 8px; font-weight: 600; font-size: 1.1rem;">
                                <i class="fas fa-save mr-2"></i> Simpan Semua Nilai
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
    document.getElementById('formPenilaian').addEventListener('submit', function(e) {
        let inputs = document.querySelectorAll('.input-kriteria');
        let isValid = true;
        
        inputs.forEach(function(input) {
            if(input.value.trim() === '') {
                isValid = false;
            }
        });

        if(!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap',
                text: 'Harap isi nilai asli untuk semua kriteria sebelum menyimpan ke dalam sistem.',
                confirmButtonColor: '#d97706',
                confirmButtonText: 'Baik, saya lengkapi'
            });
        }
    });
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>