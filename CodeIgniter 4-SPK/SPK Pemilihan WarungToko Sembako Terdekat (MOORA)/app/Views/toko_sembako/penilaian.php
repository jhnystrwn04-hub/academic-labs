<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .card { border-radius: 12px; border: none; }
    .form-control { border-radius: 8px; border: none; background-color: #f8f9fa; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075) !important; padding: 10px 15px; }
    .btn { border-radius: 8px; }
    .text-indigo { color: #4f46e5; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .badge-indigo { background-color: #4f46e5; color: #fff; }
    .table-responsive { border-radius: 8px; overflow: hidden; }
    details > summary { cursor: pointer; color: #4f46e5; font-weight: bold; outline: none; margin-bottom: 10px; }
    .sticky-card { position: sticky; top: 80px; }
</style>

<div class="container-fluid py-4">
    <div class="row">
        
        <div class="col-md-3 mb-4">
            <div class="card shadow-sm sticky-card">
                <div class="card-header bg-white border-bottom-0 py-3">
                    <h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-info-circle"></i> Info Toko</h6>
                </div>
                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 180px; border-bottom: 1px solid #eaeaea;">
                    <i class="fas fa-store text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Kode</small>
                        <small class="font-weight-bold"><?= esc($entitas['kode_toko']) ?></small>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Nama Toko</small>
                        <small class="font-weight-bold text-right"><?= esc($entitas['nama_toko']) ?></small>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Jam</small>
                        <small class="font-weight-bold text-right"><?= esc($entitas['jam_operasional'] ?: '-') ?></small>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <small class="text-muted">Kontak</small>
                        <small class="font-weight-bold text-right"><?= esc($entitas['kontak'] ?: '-') ?></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9 mb-4">
            <div class="card shadow-sm mb-0">
                <div class="card-header bg-white border-bottom-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold text-indigo">Input Nilai Kriteria</h5>
                    <span class="badge badge-dark px-3 py-1 rounded-pill"><?= count($kriteria) ?> Kriteria</span>
                </div>
                <div class="card-body bg-light">
                    
                    <div class="alert alert-info border-0 shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-info-circle"></i> Nilai asli akan otomatis dikonversi. Lihat tabel panduan di bawah setiap input untuk referensi.
                    </div>

                    <form id="formPenilaian" action="<?= base_url('toko_sembako/penilaian/save/' . $entitas['id']) ?>" method="POST">
                        
                        <?php foreach ($kriteria as $k): ?>
                            <?php 
                                $kriteria_id = $k['id'];
                                $val_asli = isset($existing_penilaian[$kriteria_id]) ? $existing_penilaian[$kriteria_id]['nilai_asli'] : '';
                                $val_konversi = isset($existing_penilaian[$kriteria_id]) ? number_format($existing_penilaian[$kriteria_id]['nilai_konversi'], 4) : '—';
                                $isNumerik = false;
                                foreach($k['konversi'] as $cek) {
                                    if ($cek['label'] === 'Nilai Numerik Langsung') {
                                        $isNumerik = true; break;
                                    }
                                }
                            ?>
                            <div class="card shadow-sm mb-3 border-0">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom-0 py-2">
                                    <div>
                                        <span class="badge badge-indigo mr-2 px-2 py-1"><?= esc($k['kode_kriteria']) ?></span>
                                        <strong class="text-dark"><?= esc($k['nama_kriteria']) ?></strong>
                                    </div>
                                    <div>
                                        <span class="badge <?= ($k['jenis'] == 'benefit') ? 'badge-success' : 'badge-warning' ?> px-2 py-1"><?= ucfirst(esc($k['jenis'])) ?></span>
                                        <span class="badge badge-secondary px-2 py-1 ml-1">Bobot: <?= number_format($k['bobot'], 4) ?></span>
                                    </div>
                                </div>
                                <div class="card-body py-2">
                                    <div class="row align-items-center mb-3">
                                        <div class="col-md-7">
                                            <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-light border-0">Nilai Asli</span>
                                                </div>
                                                <input type="<?= $isNumerik ? 'number' : 'text' ?>" step="any" class="form-control border-0 bg-white" name="kriteria_<?= $kriteria_id ?>" id="input_<?= $kriteria_id ?>" value="<?= esc($val_asli) ?>" placeholder="Masukkan nilai..." required>
                                                <?php if(!empty($k['satuan'])): ?>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-light border-0 text-muted"><?= esc($k['satuan']) ?></span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-md-5 text-right">
                                            <span class="text-muted mr-2">🏷 Hasil Konversi:</span>
                                            <span class="badge badge-indigo px-3 py-2" style="font-size: 14px;" id="badge_konversi_<?= $kriteria_id ?>"><?= $val_konversi ?></span>
                                        </div>
                                    </div>

                                    <details open class="mt-2 bg-light p-2 rounded">
                                        <summary class="text-sm"><i class="fas fa-chevron-down"></i> Tabel Panduan Konversi</summary>
                                        <?php if(empty($k['konversi'])): ?>
                                            <small class="text-muted d-block mt-2">Tidak ada data konversi yang diatur.</small>
                                        <?php elseif($isNumerik): ?>
                                            <small class="text-muted d-block mt-2"><i class="fas fa-check-circle text-success"></i> Kriteria ini menggunakan nilai numerik asli secara langsung, tidak menggunakan konversi label.</small>
                                        <?php else: ?>
                                            <div class="table-responsive shadow-sm m-0">
                                                <table class="table table-sm table-bordered table-striped bg-white m-0 text-sm">
                                                    <thead class="bg-indigo text-white">
                                                        <tr>
                                                            <th width="40%">Label / Keterangan</th>
                                                            <th width="20%">Min</th>
                                                            <th width="20%">Max</th>
                                                            <th width="20%">Nilai Konversi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($k['konversi'] as $konv): ?>
                                                            <tr>
                                                                <td><?= esc($konv['label']) ?></td>
                                                                <td><?= $konv['nilai_min'] !== null ? esc($konv['nilai_min']) : '~' ?></td>
                                                                <td><?= $konv['nilai_max'] !== null ? esc($konv['nilai_max']) : '~' ?></td>
                                                                <td class="font-weight-bold text-indigo"><?= number_format($konv['nilai_konversi'], 4) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php endif; ?>
                                    </details>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <hr class="mt-4 mb-4 border-secondary">
                        <button type="submit" class="btn btn-indigo btn-block btn-lg shadow-sm font-weight-bold" id="btnSimpan"><i class="fas fa-save"></i> Simpan Semua Nilai</button>
                        <a href="<?= base_url('toko_sembako') ?>" class="btn btn-light btn-block shadow-sm mt-2">Batal & Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('formPenilaian').addEventListener('submit', function(e) {
        let valid = true;
        let inputs = this.querySelectorAll('input[required]');
        
        inputs.forEach(function(input) {
            if (input.value.trim() === '') {
                valid = false;
            }
        });

        if (!valid) {
            e.preventDefault();
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap!',
                text: 'Harap isi nilai untuk semua kriteria sebelum menyimpan.',
                confirmButtonColor: '#4f46e5'
            });
        }
    });
</script>
<?= $this->endSection() ?>
