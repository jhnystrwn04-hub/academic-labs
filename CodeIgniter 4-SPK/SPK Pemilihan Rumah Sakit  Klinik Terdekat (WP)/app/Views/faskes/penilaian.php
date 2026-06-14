<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-primer { background-color: #0ba360; color: white; border: none; border-radius: 8px; }
    .btn-primer:hover { background-color: #09874f; color: white; }
    .badge-primer { background-color: #0ba360; color: white; border-radius: 6px; padding: 6px 10px; }
    .card-kriteria { border-radius: 12px; border: 1px solid #e5e7eb; transition: all 0.2s; }
    .card-kriteria:hover { border-color: #0ba360; box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.1); }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="container-fluid py-4">
    <form id="formPenilaian" action="<?= base_url('faskes/penilaian/save/'.$entitas['id']) ?>" method="POST">
        <div class="row">
            
            <div class="col-md-3 mb-4">
                <div class="card shadow-sm border-0" style="border-radius: 12px; position: sticky; top: 80px;">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
                        <h6 class="font-weight-bold mb-0"><i class="fas fa-hospital text-primer mr-2"></i> Info Fasilitas</h6>
                    </div>
                    <div class="d-flex justify-content-center align-items-center bg-light mx-3 mt-2" style="height: 150px; border-radius: 8px; overflow: hidden;">
                        <?php if (!empty($entitas['gambar'])): ?>
                            <img src="<?= base_url('uploads/faskes/' . $entitas['gambar']) ?>" alt="Gambar Faskes" class="w-100 h-100" style="object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-image text-muted" style="font-size: 3rem;"></i>
                        <?php endif; ?>
                    </div>
                    <div class="card-body pt-3 pb-4">
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <small class="text-muted">Kode</small>
                            <small class="font-weight-bold text-primer"><?= esc($entitas['kode_faskes']) ?></small>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <small class="text-muted">Nama</small>
                            <small class="font-weight-bold text-right" style="max-width: 65%;"><?= esc($entitas['nama_faskes']) ?></small>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <small class="text-muted">BPJS</small>
                            <small class="font-weight-bold text-success"><?= esc($entitas['status_bpjs']) ?></small>
                        </div>
                        <div class="d-flex justify-content-between pt-2">
                            <small class="text-muted">Telepon</small>
                            <small class="font-weight-bold text-right"><?= esc($entitas['telepon'] ?: '-') ?></small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-9 mb-4">
                <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
                    <div class="card-header bg-white border-bottom-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
                        <h5 class="font-weight-bold mb-0">Input Nilai Kriteria</h5>
                        <span class="badge badge-primer"><?= count($kriteria) ?> Kriteria</span>
                    </div>
                    <div class="card-body pt-0">
                        <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 8px; background-color: #eff6ff; color: #1e40af;">
                            <i class="fas fa-info-circle mr-2"></i> Masukkan nilai asli lapangan. Sistem akan mengkonversi secara otomatis berdasarkan tabel panduan di bawah setiap input.
                        </div>

                        <?php foreach ($kriteria as $k): ?>
                            <?php 
                                $kriteriaId = $k['id'];
                                $existingRow = $existing_penilaian[$kriteriaId] ?? null;
                                $nilaiAsli = $existingRow ? floatval($existingRow['nilai_asli']) : '';
                                $nilaiKonv = $existingRow ? number_format($existingRow['nilai_konversi'], 4) : '—';
                                $badgeJenis = $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning';
                            ?>
                            <div class="card card-kriteria mb-4 shadow-sm border-0">
                                <div class="card-header bg-light border-bottom-0 py-3 d-flex justify-content-between align-items-center" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                                    <div>
                                        <span class="badge badge-primer mr-2"><?= esc($k['kode_kriteria']) ?></span>
                                        <span class="font-weight-bold text-dark"><?= esc($k['nama_kriteria']) ?></span>
                                    </div>
                                    <div>
                                        <span class="badge <?= $badgeJenis ?> mr-1"><?= ucfirst($k['jenis']) ?></span>
                                        <span class="badge badge-secondary"><i class="fas fa-weight-hanging mr-1"></i><?= floatval($k['bobot']) ?></span>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="row align-items-center mb-3">
                                        <div class="col-12 col-md-8 mb-3 mb-md-0">
                                            <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text bg-white border-0 font-weight-bold">Nilai Asli</span>
                                                </div>
                                                <input type="number" step="any" name="kriteria_<?= $kriteriaId ?>" class="form-control border-0 bg-light input-nilai" value="<?= $nilaiAsli ?>" required placeholder="Masukkan angka...">
                                                <div class="input-group-append">
                                                    <span class="input-group-text bg-white border-0 text-muted"><?= esc($k['satuan'] ?: '-') ?></span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-4 text-md-right text-left">
                                            <small class="text-muted font-weight-bold mr-2">HASIL KONVERSI:</small>
                                            <span class="badge badge-primer shadow-sm" style="font-size: 14px; padding: 8px 12px;"><?= $nilaiKonv ?></span>
                                        </div>
                                    </div>

                                    <details open class="mt-3">
                                        <summary class="text-muted font-weight-bold" style="cursor: pointer; outline: none;"><small>▼ Panduan Tabel Konversi</small></summary>
                                        <div class="table-responsive mt-2">
                                            <?php if (!empty($k['konversi'])): ?>
                                                <table class="table table-sm table-bordered text-center mb-0" style="font-size: 13px;">
                                                    <thead class="bg-light">
                                                        <tr>
                                                            <th>Label (Kategori)</th>
                                                            <th>Range Min</th>
                                                            <th>Range Max</th>
                                                            <th class="text-primer">Nilai Konversi</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($k['konversi'] as $rule): ?>
                                                            <tr>
                                                                <td class="font-weight-bold text-left pl-3"><?= esc($rule['label']) ?></td>
                                                                <td><?= $rule['nilai_min'] !== null ? floatval($rule['nilai_min']) : '~' ?></td>
                                                                <td><?= $rule['nilai_max'] !== null ? floatval($rule['nilai_max']) : '~' ?></td>
                                                                <td class="font-weight-bold text-primer"><?= number_format($rule['nilai_konversi'], 4) ?></td>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                    </tbody>
                                                </table>
                                            <?php else: ?>
                                                <div class="alert alert-light border mb-0 py-2"><small>Kriteria ini menggunakan nilai numerik langsung (tidak ada rentang konversi).</small></div>
                                            <?php endif; ?>
                                        </div>
                                    </details>
                                </div>
                            </div>
                        <?php endforeach; ?>

                        <div class="row mt-5">
                            <div class="col-md-8">
                                <button type="submit" class="btn btn-primer shadow-sm btn-block py-2 font-weight-bold" style="border-radius: 8px;">
                                    <i class="fas fa-save mr-2"></i> Simpan Semua Nilai
                                </button>
                            </div>
                            <div class="col-md-4">
                                <a href="<?= base_url('faskes') ?>" class="btn btn-light shadow-sm btn-block py-2 font-weight-bold" style="border-radius: 8px;">Batal</a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    // Validasi form sebelum submit menggunakan SweetAlert2
    document.getElementById('formPenilaian').addEventListener('submit', function(e) {
        let inputs = document.querySelectorAll('.input-nilai');
        let isValid = true;
        
        inputs.forEach(function(input) {
            if (input.value.trim() === '') {
                isValid = false;
            }
        });

        if (!isValid) {
            e.preventDefault(); // Stop form submission
            Swal.fire({
                icon: 'warning',
                title: 'Data Belum Lengkap',
                text: 'Harap isi nilai untuk semua kriteria sebelum menyimpan.',
                confirmButtonColor: '#0ba360',
                confirmButtonText: 'Mengerti',
                customClass: {
                    popup: 'border-radius-12'
                }
            });
        }
    });
</script>
<?= $this->endSection() ?>