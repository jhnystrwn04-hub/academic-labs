<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .btn-indigo { background-color: #4f46e5; color: white; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .badge-indigo { background-color: #e0e7ff; color: #4f46e5; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .input-custom { border-radius: 8px; border: 0; box-shadow: 0 1px 2px rgba(0,0,0,0.05); background-color: #f8f9fa; }
    details > summary { cursor: pointer; list-style: none; }
    details > summary::-webkit-details-marker { display: none; }
</style>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-3 mb-4">
            <div class="card card-custom" style="position: sticky; top: 80px;">
                <div class="card-header bg-white py-3 text-center border-bottom-0">
                    <h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-info-circle"></i> Info Dompet Digital</h6>
                </div>
                <div class="card-body p-0 text-center bg-light pt-3">
                    <div style="width: 80px; height: 80px; background: #e0e7ff; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; color: #4f46e5; font-size: 2rem; margin: 0 auto;">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Kode</small>
                        <small class="font-weight-bold text-dark"><?= esc($entitas['kode_ecommerce']) ?></small>
                    </div>
                    <div class="d-flex justify-content-between border-bottom py-2">
                        <small class="text-muted">Nama</small>
                        <small class="font-weight-bold text-dark"><?= esc($entitas['nama_ecommerce']) ?></small>
                    </div>
                    <div class="d-flex flex-column py-2">
                        <small class="text-muted mb-1">Website</small>
                        <small><a href="<?= esc($entitas['url_website']) ?>" target="_blank" class="text-indigo text-truncate d-block"><?= esc($entitas['url_website']) ?: '-' ?></a></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-9 mb-4">
            <div class="card card-custom">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold text-dark">Input Nilai Kriteria</h5>
                    <span class="badge badge-indigo px-3 py-2" style="border-radius: 8px;"><?= count($kriteria) ?> Kriteria</span>
                </div>
                
                <div class="card-body bg-light">
                    <div class="alert alert-info border-0" style="border-radius: 8px; background-color: #e0e7ff; color: #3730a3;">
                        <i class="fas fa-lightbulb"></i> Masukkan nilai asli berdasarkan survei atau kuesioner. Sistem akan otomatis mengubahnya menjadi nilai konversi (bobot) saat disimpan.
                    </div>

                    <form action="<?= base_url('ecommerce/penilaian/save/'.$entitas['id']) ?>" method="post" id="formPenilaian">
                        
                        <?php foreach($kriteria as $k): ?>
                            <?php 
                                $kId = $k['id'];
                                $valAsli = isset($existing_penilaian[$kId]) ? $existing_penilaian[$kId]['nilai_asli'] : '';
                                $valKonv = isset($existing_penilaian[$kId]) ? $existing_penilaian[$kId]['nilai_konversi'] : '—';
                            ?>
                            <div class="card card-custom mb-3 border">
                                <div class="card-body p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-3 border-bottom pb-2">
                                        <div>
                                            <span class="badge badge-indigo border mr-1"><?= $k['kode_kriteria'] ?></span>
                                            <strong class="text-dark"><?= $k['nama_kriteria'] ?></strong>
                                        </div>
                                        <div>
                                            <span class="badge <?= strtolower($k['jenis']) == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst($k['jenis']) ?></span>
                                            <span class="badge badge-secondary">Bobot: <?= (float)$k['bobot'] ?></span>
                                        </div>
                                    </div>

                                    <div class="row align-items-center mb-3">
                                        <div class="col-md-8">
                                            <div class="input-group">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text border-0 bg-white shadow-sm" style="border-radius: 8px 0 0 8px;">Nilai Asli</span>
                                                </div>
                                                <input type="text" name="nilai[<?= $kId ?>]" id="input_<?= $kId ?>" class="form-control input-custom input-nilai" value="<?= esc($valAsli) ?>" placeholder="Masukkan nilai...">
                                                <div class="input-group-append">
                                                    <span class="input-group-text border-0 bg-white shadow-sm" style="border-radius: 0 8px 8px 0;"><?= esc($k['satuan']) ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-right">
                                            <span class="text-muted small d-block">Hasil Konversi Tersimpan:</span>
                                            <span class="badge badge-indigo px-3 py-2" style="font-size: 15px; border-radius: 8px;" id="badge_konversi_<?= $kId ?>">
                                                <?= $valKonv ?>
                                            </span>
                                        </div>
                                    </div>

                                    <details open class="mt-2">
                                        <summary class="font-weight-bold text-indigo small mb-2"><i class="fas fa-chevron-down mr-1"></i> Panduan Konversi</summary>
                                        <?php if(empty($k['konversi'])): ?>
                                            <div class="alert alert-light border small py-2 mb-0 text-muted">Kriteria ini menggunakan nilai numerik langsung.</div>
                                        <?php else: ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered m-0 small bg-white">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>Label Range</th>
                                                            <th>Min</th>
                                                            <th>Max</th>
                                                            <th class="text-center">Nilai Konversi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($k['konversi'] as $konv): ?>
                                                            <tr>
                                                                <td><?= esc($konv['label']) ?></td>
                                                                <td><?= esc($konv['nilai_min']) ?></td>
                                                                <td><?= esc($konv['nilai_max']) ?></td>
                                                                <td class="text-center font-weight-bold text-indigo"><?= (float)$konv['nilai_konversi'] ?></td>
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

                        <div class="mt-4 pt-3 border-top d-flex gap-2">
                            <a href="<?= base_url('ecommerce') ?>" class="btn btn-light" style="border-radius: 8px; flex: 1;">Batal</a>
                            <button type="submit" class="btn btn-indigo font-weight-bold py-2" style="border-radius: 8px; flex: 3;"><i class="fas fa-save"></i> Simpan Semua Nilai</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('formPenilaian').addEventListener('submit', function(e) {
    let inputs = document.querySelectorAll('.input-nilai');
    let valid = true;

    inputs.forEach(function(input) {
        if(input.value.trim() === '') {
            valid = false;
        }
    });

    if(!valid) {
        e.preventDefault();
        Swal.fire({
            icon: 'warning',
            title: 'Incomplete Data!',
            text: 'Harap isi nilai asli untuk SEMUA kriteria sebelum menyimpan.',
            confirmButtonColor: '#4f46e5',
            confirmButtonText: 'Oke, lengkapi'
        });
    }
});
</script>
<?= $this->endSection() ?>

