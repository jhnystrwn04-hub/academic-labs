<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; border: none;}
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .btn-outline-indigo { border: 2px solid #d97706; color: #d97706; border-radius: 8px; font-weight: 600;}
    .btn-outline-indigo:hover { background-color: #d97706; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .table-hover tbody tr:hover { background-color: #f8fafc; }
</style>

<div class="container-fluid py-4">
    
    <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card card-custom h-100 bg-indigo text-white">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-white-50 text-uppercase font-weight-bold mb-1">Total Kriteria</h6>
                        <h2 class="mb-0 font-weight-bold"><?= $jumlahKriteria ?></h2>
                    </div>
                    <i class="fas fa-list fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        
        <?php 
            $isValidBobot = (abs($totalBobot - 1.0) < 0.0001); 
            $bobotColorClass = $isValidBobot ? 'text-success' : 'text-danger';
            $barColorClass = $isValidBobot ? 'bg-success' : 'bg-danger';
        ?>
        
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card card-custom h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase font-weight-bold mb-1">Total Bobot</h6>
                        <h2 class="mb-0 font-weight-bold <?= $bobotColorClass ?>"><?= number_format($totalBobot, 4) ?></h2>
                    </div>
                    <i class="fas fa-balance-scale fa-3x text-light"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted text-uppercase font-weight-bold mb-1">Status Penilaian</h6>
                        <?php if($isValidBobot): ?>
                            <h4 class="mb-0 font-weight-bold text-success"><i class="fas fa-check-circle mr-1"></i> Valid</h4>
                        <?php else: ?>
                            <h4 class="mb-0 font-weight-bold text-danger"><i class="fas fa-times-circle mr-1"></i> Perlu Diperbaiki</h4>
                        <?php endif; ?>
                    </div>
                    <i class="fas fa-shield-alt fa-3x text-light"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-4 p-3 bg-white">
        <div class="d-flex justify-content-between mb-1">
            <small class="font-weight-bold text-dark">Alokasi Bobot Total: <?= number_format($totalBobot, 4) ?> / 1.0000</small>
            <small class="font-weight-bold <?= $bobotColorClass ?>"><?= min($totalBobot * 100, 100) ?>%</small>
        </div>
        <div class="progress shadow-sm" style="height: 12px; border-radius: 6px; background-color: #f1f5f9;">
            <div class="progress-bar <?= $barColorClass ?>" role="progressbar" style="width: <?= min($totalBobot * 100, 100) ?>%"></div>
        </div>
        <?php if(!$isValidBobot): ?>
            <small class="text-danger mt-2"><i class="fas fa-exclamation-triangle"></i> Sistem tidak dapat memproses matriks SPK jika total bobot bukan 1.0000. Silakan atur bobot.</small>
        <?php endif; ?>
    </div>

    <div class="card card-custom">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap">
            <h4 class="mb-0 font-weight-bold text-dark">Manajemen Data Kriteria</h4>
            <div class="d-flex mt-3 mt-md-0" style="gap: 10px;">
                <button type="button" class="btn btn-outline-indigo shadow-sm" data-toggle="modal" data-target="#modalAturBobot">
                    <i class="fas fa-balance-scale mr-1"></i> Atur Bobot
                </button>
                <a href="<?= base_url('kriteria/create') ?>" class="btn btn-indigo shadow-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Kriteria
                </a>
            </div>
        </div>

        <div class="card-body pt-0">
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 1px;">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="25%">Nama Kriteria</th>
                            <th width="20%">Bobot</th>
                            <th width="10%">Jenis</th>
                            <th width="10%">Satuan</th>
                            <th width="10%" class="text-center">Konversi</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kriteria as $k) : ?>
                            <tr>
                                <td class="font-weight-bold"><?= $no++ ?></td>
                                <td><span class="badge" style="background-color: #fef3c7; color: #b45309;"><?= esc($k['kode_kriteria']) ?></span></td>
                                <td class="font-weight-bold text-dark"><?= esc($k['nama_kriteria']) ?></td>
                                <td>
                                    <div>
                                        <span class="font-weight-bold"><?= number_format($k['bobot'], 4) ?></span>
                                        <div class="progress mt-1" style="height:4px; border-radius:2px; background-color: #f1f5f9;">
                                            <div class="progress-bar bg-indigo" style="width:<?= floatval($k['bobot']) * 100 ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if($k['jenis'] == 'benefit'): ?>
                                        <span class="badge badge-success px-2 py-1">Benefit</span>
                                    <?php else: ?>
                                        <span class="badge badge-warning text-dark px-2 py-1">Cost</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($k['satuan'] ?: '-') ?></td>
                                <td class="text-center">
                                    <span class="badge badge-secondary"><?= count($k['konversi']) ?> Baris</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center" style="gap: 5px;">
                                        <a href="<?= base_url('kriteria/konversi/' . $k['id']) ?>" class="btn btn-info btn-sm shadow-sm" title="Atur Konversi">
                                            <i class="fas fa-table"></i>
                                        </a>
                                        <a href="<?= base_url('kriteria/edit/' . $k['id']) ?>" class="btn btn-warning btn-sm shadow-sm text-white" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="<?= base_url('kriteria/delete/' . $k['id']) ?>" method="POST" class="d-inline" onsubmit="return confirm('Hapus Kriteria <?= esc($k['nama_kriteria']) ?>? Data penilaian dan konversi terkait juga akan terhapus.')">
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(empty($kriteria)): ?>
                            <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data kriteria.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAturBobot" tabindex="-1" role="dialog" aria-labelledby="modalAturBobotLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <form action="<?= base_url('kriteria/update-bobot-batch') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="modal-content border-0" style="border-radius: 12px;">
                <div class="modal-header bg-indigo text-white border-bottom-0" style="border-radius: 12px 12px 0 0;">
                    <h5 class="modal-title font-weight-bold" id="modalAturBobotLabel">⚖ Atur Distribusi Bobot Kriteria</h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info border-0 shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-info-circle mr-2"></i> Total seluruh bobot harus persis <strong>1.0000</strong>. Gunakan 4 angka desimal.
                    </div>
                    
                    <div class="table-responsive border rounded mb-3">
                        <table class="table table-sm table-striped mb-0 align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th width="15%" class="pl-3">Kode</th>
                                    <th width="45%">Nama Kriteria</th>
                                    <th width="15%">Jenis</th>
                                    <th width="25%" class="pr-3 text-center">Input Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($kriteria as $k): ?>
                                    <tr>
                                        <td class="pl-3 font-weight-bold text-indigo"><?= $k['kode_kriteria'] ?></td>
                                        <td><?= esc($k['nama_kriteria']) ?></td>
                                        <td>
                                            <?= $k['jenis'] == 'benefit' ? '<span class="badge badge-success">Benefit</span>' : '<span class="badge badge-warning">Cost</span>' ?>
                                        </td>
                                        <td class="pr-3">
                                            <input type="number" name="bobot[<?= $k['id'] ?>]" step="0.0001" min="0" max="1" value="<?= floatval($k['bobot']) ?>" class="form-control bobot-input text-center font-weight-bold" required>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 p-3 rounded" id="totalBobotDisplay" style="background:#f8f9fa;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark">Total Bobot Kalkulasi:</span>
                            <span id="totalBobotNilai" class="font-weight-bold" style="font-size: 1.5rem;">0.0000</span>
                        </div>
                        <div class="progress mt-2 shadow-sm" style="height:10px; border-radius:5px; background-color: #e2e8f0;">
                            <div id="totalBobotBar" class="progress-bar" style="width:0%"></div>
                        </div>
                        <small id="totalBobotPesan" class="mt-2 d-block text-center font-weight-bold"></small>
                    </div>

                </div>
                <div class="modal-footer border-top-0 bg-light" style="border-radius: 0 0 12px 12px;">
                    <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-success shadow-sm" id="btnSimpanBobot" style="border-radius: 8px;" disabled>
                        <i class="fas fa-save mr-1"></i> Simpan Bobot
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.bobot-input');
        const displayNilai = document.getElementById('totalBobotNilai');
        const displayBar = document.getElementById('totalBobotBar');
        const displayPesan = document.getElementById('totalBobotPesan');
        const btnSimpan = document.getElementById('btnSimpanBobot');

        function calculateTotal() {
            let total = 0;
            inputs.forEach(input => {
                let val = parseFloat(input.value);
                if (!isNaN(val)) {
                    total += val;
                }
            });

            // Toleransi floating point
            let isExact = Math.abs(total - 1.0) < 0.00005;
            let formattedTotal = total.toFixed(4);
            let percent = Math.min(total * 100, 100);

            displayNilai.textContent = formattedTotal;
            displayBar.style.width = percent + '%';

            if (isExact) {
                displayNilai.className = 'font-weight-bold text-success';
                displayBar.className = 'progress-bar bg-success';
                displayPesan.textContent = '✅ Bobot valid! Siap disimpan.';
                displayPesan.className = 'mt-2 d-block text-center font-weight-bold text-success';
                btnSimpan.disabled = false;
            } else {
                displayNilai.className = 'font-weight-bold text-danger';
                displayBar.className = 'progress-bar bg-danger';
                displayPesan.textContent = '❌ Total bobot harus 1.0000. Saat ini: ' + formattedTotal;
                displayPesan.className = 'mt-2 d-block text-center font-weight-bold text-danger';
                btnSimpan.disabled = true;
            }
        }

        // Trigger on change
        inputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        // Trigger saat modal dibuka pertama kali
        $('#modalAturBobot').on('shown.bs.modal', function () {
            calculateTotal();
        });
    });
</script>
<?= $this->endSection() ?>

<?= $this->endSection() ?>