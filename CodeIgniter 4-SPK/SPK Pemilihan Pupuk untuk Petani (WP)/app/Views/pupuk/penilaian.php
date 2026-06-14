<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-12 col-md-3 mb-4 mb-md-0">
        <div class="card border-0 shadow-sm p-3" style="border-radius: 12px; position: sticky; top: 80px;">
            <div class="text-center mb-3">
                <?php if(!empty($pupuk['gambar'])): ?>
                    <img src="<?= base_url('uploads/pupuk/' . $pupuk['gambar']) ?>" alt="Gambar" class="img-fluid rounded shadow-sm" style="max-height: 120px;">
                <?php else: ?>
                    <i class="fa fa-seedling fa-5x text-indigo"></i>
                <?php endif; ?>
            </div>
            <h6 class="font-weight-bold text-center"><?= esc($pupuk['nama_pupuk']) ?></h6>
            <div class="d-flex justify-content-between border-bottom py-1">
                <small class="text-muted">Kode</small>
                <small class="font-weight-bold"><?= $pupuk['kode_pupuk'] ?></small>
            </div>
            <div class="d-flex justify-content-between border-bottom py-1">
                <small class="text-muted">Jenis</small>
                <small class="font-weight-bold"><?= esc($pupuk['jenis_pupuk']) ?></small>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-9">
        <form action="<?= base_url('pupuk/penilaian/save/'.$pupuk['id']) ?>" method="post" id="formPenilaian">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 pt-4">
                    <h5 class="text-indigo">Input Nilai Kriteria <span class="badge badge-indigo"><?= count($kriteria) ?></span></h5>
                </div>
                <div class="card-body">
                    <?php foreach ($kriteria as $k): 
                        $val = $existing_penilaian[$k['id']]['nilai_asli'] ?? '';
                        $konv = $existing_penilaian[$k['id']]['nilai_konversi'] ?? '—';
                    ?>
                    <div class="card mb-3 border-0 shadow-sm" style="border-radius: 8px;">
                        <div class="card-header bg-light border-0">
                            <span class="badge badge-indigo"><?= $k['kode_kriteria'] ?></span>
                            <strong><?= $k['nama_kriteria'] ?></strong>
                            <span class="badge <?= $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= $k['jenis'] ?></span>
                        </div>
                        <div class="card-body">
                            <div class="input-group mb-3">
                                <input type="number" step="any" name="nilai[<?= $k['id'] ?>]" class="form-control" value="<?= $val ?>" placeholder="Masukkan nilai asli" required>
                                <div class="input-group-append">
                                    <span class="badge badge-indigo p-2" style="border-radius: 0 8px 8px 0;">HASIL: <?= $konv ?></span>
                                </div>
                            </div>
                            
                            <details open>
                                <summary class="text-primary small cursor-pointer">▼ Tabel Panduan Konversi</summary>
                                <div class="table-responsive mt-2">
                                    <table class="table table-sm table-bordered small">
                                        <thead><tr><th>Label</th><th>Min</th><th>Max</th><th>Konversi</th></tr></thead>
                                        <tbody>
                                            <?php foreach ($k['konversi'] as $rule): ?>
                                            <tr><td><?= $rule['label'] ?></td><td><?= $rule['nilai_min'] ?></td><td><?= $rule['nilai_max'] ?></td><td><?= $rule['nilai_konversi'] ?></td></tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </details>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <button type="submit" class="btn btn-indigo btn-block text-white" style="border-radius: 8px;">💾 Simpan Semua Nilai</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.getElementById('formPenilaian').onsubmit = function(e) {
        let inputs = document.querySelectorAll('input[type="number"]');
        for(let input of inputs) {
            if(input.value === "") {
                e.preventDefault();
                Swal.fire('Peringatan', 'Harap isi nilai untuk semua kriteria sebelum menyimpan.', 'warning');
                return false;
            }
        }
    };
</script>
<?= $this->endSection() ?>