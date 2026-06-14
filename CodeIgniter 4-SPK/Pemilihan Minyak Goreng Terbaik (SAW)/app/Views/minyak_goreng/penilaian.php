<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: 0; }
    .custom-input { border: 0; border-radius: 8px; }
    .badge-indigo { background-color: #4f46e5; color: white; font-weight: bold; border-radius: 8px; }
    .sticky-sidebar { position: -webkit-sticky; position: sticky; top: 20px; z-index: 10; }
</style>

<div class="container-fluid py-4">
    <form id="formPenilaian" action="<?= base_url('minyak-goreng/penilaian/save/' . $minyak['id']) ?>" method="post">
        <?= csrf_field() ?>
        
        <div class="row">
            <div class="col-12 col-md-3 mb-4">
                <div class="card card-custom shadow-sm sticky-sidebar">
                    <div class="card-header bg-white py-3 border-0" style="border-radius: 12px 12px 0 0;">
                        <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-info-circle text-indigo mr-2"></i>Info Minyak Goreng</h6>
                    </div>
                    <div class="p-3 bg-light text-center border-bottom border-top">
                        <div class="bg-white p-0 d-inline-flex align-items-center justify-content-center shadow-sm w-100 overflow-hidden" style="height: 160px; border-radius: 8px;">
                            <?php if(!empty($minyak['gambar']) && file_exists(FCPATH . 'uploads/alternatif/' . $minyak['gambar'])): ?>
                                <img src="<?= base_url('uploads/alternatif/' . $minyak['gambar']) ?>" alt="Gambar" style="width:100%; height:100%; object-fit:cover;">
                            <?php else: ?>
                                <i class="fas fa-tint fa-4x text-indigo"></i>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="card-body py-2">
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <small class="text-muted">Kode</small>
                            <small class="font-weight-bold text-indigo"><?= esc($minyak['kode_minyak']) ?></small>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <small class="text-muted">Nama Merek</small>
                            <small class="font-weight-bold text-dark"><?= esc($minyak['nama_minyak']) ?></small>
                        </div>
                        <div class="py-2">
                            <small class="text-muted d-block mb-1">Catatan</small>
                            <p class="small text-secondary font-italic m-0" style="line-height: 1.4;"><?= esc($minyak['deskripsi']) ?></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-9 mb-4">
                <div class="card card-custom shadow-sm mb-4">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
                        <h5 class="m-0 font-weight-bold text-dark">Input Nilai Kriteria Alternatif</h5>
                        <span class="badge badge-pill badge-secondary px-3 py-1"><?= count($kriteria) ?> Kriteria Total</span>
                    </div>
                    <div class="card-body bg-light-gray">
                        <div class="alert alert-info border-0 mb-4 small shadow-sm" style="border-radius: 8px;">
                            <i class="fas fa-info-circle mr-2"></i> Nilai asli yang Anda masukkan akan secara otomatis diproses ke dalam matriks normalisasi SAW. Silakan lihat tabel panduan range konversi yang berada di bawah masing-masing form input untuk melihat standarisasi bobot nilai.
                        </div>

                        <?php foreach ($kriteria as $k) : ?>
                            <?php 
                                $kId = $k['id'];
                                $valAsli = isset($existing_penilaian[$kId]) ? $existing_penilaian[$kId]['nilai_asli'] : '';
                                $valKonv = isset($existing_penilaian[$kId]) ? $existing_penilaian[$kId]['nilai_konversi'] : null;
                            ?>
                            <div class="card card-custom shadow-sm mb-4">
                                <div class="card-header bg-white d-flex justify-content-between align-items-center py-2 border-0" style="border-radius: 12px 12px 0 0;">
                                    <div>
                                        <span class="badge px-2 py-1 mr-2 text-white" style="background-color: #4f46e5; border-radius: 6px;"><?= esc($k['kode_kriteria']) ?></span>
                                        <span class="font-weight-bold text-dark"><?= esc($k['nama_kriteria']) ?></span>
                                    </div>
                                    <div>
                                        <span class="badge badge-<?= ($k['jenis'] == 'benefit') ? 'success' : 'warning' ?> text-capitalize px-2 py-1 mr-1">
                                            <?= esc($k['jenis']) ?>
                                        </span>
                                        <span class="badge badge-light text-muted px-2 py-1" style="border: 1px solid #cbd5e1;">
                                            Bobot: <?= number_format((float)$k['bobot'], 4) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="card-body py-3 border-top">
                                    <div class="form-row align-items-center">
                                        <div class="col-sm-8">
                                            <label class="small font-weight-bold text-muted mb-1">Masukkan Nilai Asli / Riil</label>
                                            <div class="input-group mb-2 shadow-sm" style="border-radius: 8px;">
                                                <input type="text" 
                                                       name="nilai_asli[<?= $k['id'] ?>]" 
                                                       id="input_<?= $k['id'] ?>" 
                                                       value="<?= old('nilai_asli.' . $k['id'], $valAsli) ?>" 
                                                       class="form-control bg-light custom-input input-nilai-kriteria" 
                                                       placeholder="Ketik nilai/kategori kriteria..."
                                                       data-kriteria="<?= esc($k['nama_kriteria']) ?>">
                                                <?php if (!empty($k['satuan'])) : ?>
                                                    <div class="input-group-append">
                                                        <span class="input-group-text bg-white border-0 text-muted small px-3" style="border-top-right-radius: 8px; border-bottom-right-radius: 8px; font-weight: 600;">
                                                            <?= esc($k['satuan']) ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="col-sm-4 text-right">
                                            <small class="text-muted d-block mb-1">Hasil Rekaman Nilai Konversi:</small>
                                            <span class="badge badge-indigo px-3 py-2 text-md shadow-sm" id="badge_konversi_<?= $k['id'] ?>" style="font-size: 14px;">
                                                <?= ($valKonv !== null) ? number_format((float)$valKonv, 4) : '—' ?>
                                            </span>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <details open class="small text-muted">
                                            <summary class="font-weight-bold text-indigo cursor-pointer mb-2" style="cursor: pointer; outline: none;">
                                                <i class="fas fa-table mr-1"></i> Panduan Aturan Konversi Kriteria
                                            </summary>
                                            
                                            <?php if (!empty($k['konversi']) && $k['konversi'][0]['nilai_min'] !== null) : ?>
                                                <div class="table-responsive mt-1" style="border-radius: 8px;">
                                                    <table class="table table-sm table-bordered table-striped mb-0 bg-white" style="font-size: 11px;">
                                                        <thead class="bg-light text-dark">
                                                            <tr>
                                                                <th>Label Klasifikasi</th>
                                                                <th class="text-center">Nilai Min</th>
                                                                <th class="text-center">Nilai Max</th>
                                                                <th class="text-center" style="color: #4f46e5;">Nilai Output Konversi</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php foreach ($k['konversi'] as $konv) : ?>
                                                                <tr>
                                                                    <td class="font-weight-bold text-dark"><?= esc($konv['label']) ?></td>
                                                                    <td class="text-center"><?= number_format((float)$konv['nilai_min'], 2) ?></td>
                                                                    <td class="text-center"><?= number_format((float)$konv['nilai_max'], 2) ?></td>
                                                                    <td class="text-center font-weight-bold text-primary"><?= number_format((float)$konv['nilai_konversi'], 4) ?></td>
                                                                </tr>
                                                            <?php endforeach; ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            <?php else: ?>
                                                <div class="p-2 bg-white border rounded" style="border-radius: 8px;">
                                                    <i class="fas fa-bolt text-warning mr-1"></i> Kriteria ini dikonfigurasi menggunakan <strong>Nilai Numerik Langsung</strong> tanpa klasifikasi range bertingkat.
                                                </div>
                                            <?php endif; ?>
                                        </details>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="row mt-4">
                            <div class="col-10">
                                <button type="submit" class="btn btn-indigo btn-block font-weight-bold py-2 shadow">
                                    <i class="fas fa-save mr-2"></i> 💾 Simpan Semua Nilai Penilaian
                                </button>
                            </div>
                            <div class="col-2">
                                <a href="<?= base_url('minyak-goreng') ?>" class="btn btn-light text-muted btn-block font-weight-bold py-2 shadow-sm" style="border-radius: 8px;">
                                    Batal
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('formPenilaian').addEventListener('submit', function(e) {
        let inputs = document.querySelectorAll('.input-nilai-kriteria');
        let isValid = true;
        let kriteriaKosong = [];

        inputs.forEach(function(input) {
            if (input.value.trim() === '') {
                isValid = false;
                kriteriaKosong.push(input.getAttribute('data-kriteria'));
            }
        });

        if (!isValid) {
            e.preventDefault(); // Menghentikan submit form
            Swal.fire({
                icon: 'warning',
                title: 'Formulir Belum Lengkap',
                html: 'Harap isi nilai untuk seluruh kriteria sebelum menyimpan data.<br><br><small class="text-danger font-weight-bold">Kriteria Kosong: ' + kriteriaKosong.join(', ') + '</small>',
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Siap, Lengkapi Data'
            });
        }
    });
</script>
<?= $this->endSection() ?>