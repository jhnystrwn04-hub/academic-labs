<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-primer { background-color: #0ba360; color: white; }
    .btn-primer { background-color: #0ba360; color: white; border: none; }
    .btn-primer:hover { background-color: #09874f; color: white; }
    .btn-outline-primer { border: 1px solid #0ba360; color: #0ba360; }
    .btn-outline-primer:hover { background-color: #0ba360; color: white; }
    .text-primer { color: #0ba360; }
</style>

<div class="container-fluid py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm border-0" style="border-radius: 8px;"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm border-0" style="border-radius: 8px;"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 4px solid #0ba360 !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-primer rounded-circle d-flex justify-content-center align-items-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-list text-white fa-lg"></i>
                    </div>
                    <div class="ml-3">
                        <small class="text-muted font-weight-bold text-uppercase">Total Kriteria</small>
                        <h4 class="mb-0 font-weight-bold text-dark"><?= $jumlahKriteria ?> Kriteria</h4>
                    </div>
                </div>
            </div>
        </div>
        
        <?php 
            $isValid = abs($totalBobot - 1.0) < 0.0001; 
            $colorClass = $isValid ? 'success' : 'danger';
            $bgProgress = $isValid ? 'bg-success' : 'bg-danger';
        ?>
        
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px; border-left: 4px solid <?= $isValid ? '#10b981' : '#ef4444' ?> !important;">
                <div class="card-body d-flex align-items-center">
                    <div class="bg-<?= $colorClass ?> rounded-circle d-flex justify-content-center align-items-center text-white" style="width: 50px; height: 50px;">
                        <i class="fas fa-balance-scale fa-lg"></i>
                    </div>
                    <div class="ml-3">
                        <small class="text-muted font-weight-bold text-uppercase">Total Bobot</small>
                        <h4 class="mb-0 font-weight-bold text-<?= $colorClass ?>"><?= number_format($totalBobot, 4) ?></h4>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <small class="text-muted font-weight-bold text-uppercase">Status Perhitungan</small>
                        <div class="mt-1">
                            <?php if($isValid): ?>
                                <span class="badge badge-success px-3 py-2" style="border-radius: 8px;"><i class="fas fa-check-circle mr-1"></i> Valid</span>
                            <?php else: ?>
                                <span class="badge badge-danger px-3 py-2" style="border-radius: 8px;"><i class="fas fa-times-circle mr-1"></i> Perlu Diperbaiki</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-1">
                <span class="font-weight-bold text-dark">Alokasi Bobot Total</span>
                <span class="font-weight-bold text-<?= $colorClass ?>"><?= number_format($totalBobot, 4) ?> / 1.0000</span>
            </div>
            <div class="progress shadow-sm" style="height: 12px; border-radius: 6px;">
                <div class="progress-bar <?= $bgProgress ?> progress-bar-striped" role="progressbar" style="width: <?= min($totalBobot * 100, 100) ?>%"></div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
            <h5 class="font-weight-bold mb-0 text-dark">Daftar Kriteria</h5>
            <div>
                <button type="button" class="btn btn-outline-primer shadow-sm mr-2" style="border-radius: 8px;" data-toggle="modal" data-target="#modalAturBobot">
                    <i class="fas fa-balance-scale mr-1"></i> Atur Bobot
                </button>
                <a href="<?= base_url('kriteria/create') ?>" class="btn btn-primer shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-plus mr-1"></i> Tambah Kriteria
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="text-muted">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="25%">Nama Kriteria</th>
                            <th width="15%">Bobot</th>
                            <th width="10%">Jenis</th>
                            <th width="10%">Satuan</th>
                            <th width="10%" class="text-center">Konversi</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kriteria as $k): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge bg-light text-dark border p-2" style="border-radius: 6px;"><?= esc($k['kode_kriteria']) ?></span></td>
                                <td class="font-weight-bold"><?= esc($k['nama_kriteria']) ?></td>
                                <td>
                                    <div>
                                        <span class="font-weight-bold"><?= number_format($k['bobot'], 4) ?></span>
                                        <div class="progress mt-1 shadow-sm" style="height: 6px; border-radius: 3px;">
                                            <div class="progress-bar bg-primer" style="width: <?= $k['bobot'] * 100 ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge <?= $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?> p-2" style="border-radius: 6px;">
                                        <?= ucfirst($k['jenis']) ?>
                                    </span>
                                </td>
                                <td><?= esc($k['satuan'] ?: '-') ?></td>
                                <td class="text-center">
                                    <span class="badge badge-secondary p-2" style="border-radius: 6px;">
                                        <?= count($k['konversi'] ?? []) ?> Aturan
                                    </span>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('kriteria/konversi/'.$k['id']) ?>" class="btn btn-info btn-sm shadow-sm" style="border-radius: 6px;" title="Atur Konversi">
                                        <i class="fas fa-table"></i>
                                    </a>
                                    <a href="<?= base_url('kriteria/edit/'.$k['id']) ?>" class="btn btn-warning btn-sm shadow-sm text-white" style="border-radius: 6px;" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="<?= base_url('kriteria/delete/'.$k['id']) ?>" method="POST" class="d-inline form-confirm" data-text="Hapus kriteria ini? Semua aturan konversi dan nilai terkait akan terhapus.">
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" style="border-radius: 6px;" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(empty($kriteria)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">Belum ada data kriteria.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAturBobot" tabindex="-1" aria-labelledby="modalAturBobotLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: 0;">
            <form action="<?= base_url('kriteria/update-bobot-batch') ?>" method="POST">
                <div class="modal-header bg-white border-bottom" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
                    <h5 class="modal-title font-weight-bold" id="modalAturBobotLabel">⚖ Atur Distribusi Bobot Kriteria</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body pb-0">
                    <div class="alert alert-info border-0 shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-info-circle mr-1"></i> Total keseluruhan bobot harus <strong>persis 1.0000</strong>. Gunakan 4 angka di belakang koma.
                    </div>
                    <div class="table-responsive mt-3">
                        <table class="table table-bordered align-middle">
                            <thead class="bg-light">
                                <tr>
                                    <th width="15%">Kode</th>
                                    <th width="45%">Nama Kriteria</th>
                                    <th width="15%">Jenis</th>
                                    <th width="25%">Input Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kriteria as $k): ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= esc($k['kode_kriteria']) ?></td>
                                        <td><?= esc($k['nama_kriteria']) ?></td>
                                        <td><span class="badge <?= $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst($k['jenis']) ?></span></td>
                                        <td>
                                            <input type="number" name="bobot[<?= $k['id'] ?>]" step="0.0001" min="0" max="1" value="<?= floatval($k['bobot']) ?>" class="form-control bobot-input text-center font-weight-bold shadow-sm" style="border-radius: 6px;">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 p-3 shadow-sm border" id="totalBobotDisplay" style="background:#f8f9fa; border-radius: 12px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-muted text-uppercase">Total Kalkulasi Bobot:</span>
                            <span id="totalBobotNilai" class="font-weight-bold" style="font-size: 1.5rem;">0.0000</span>
                        </div>
                        <div class="progress mt-2 shadow-sm" style="height: 10px; border-radius: 5px;">
                            <div id="totalBobotBar" class="progress-bar" role="progressbar" style="width:0%"></div>
                        </div>
                        <small id="totalBobotPesan" class="mt-2 d-block text-center font-weight-bold"></small>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-4">
                    <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" id="btnSimpanBobot" class="btn btn-success shadow-sm" style="border-radius: 8px;" disabled>
                        <i class="fas fa-save mr-1"></i> Simpan Bobot
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.bobot-input');
        const display = document.getElementById('totalBobotNilai');
        const bar = document.getElementById('totalBobotBar');
        const pesan = document.getElementById('totalBobotPesan');
        const btnSimpan = document.getElementById('btnSimpanBobot');

        function calcTotal() {
            let total = 0;
            inputs.forEach(input => {
                let val = parseFloat(input.value);
                if (!isNaN(val)) total += val;
            });
            
            let formattedTotal = total.toFixed(4);
            display.innerText = formattedTotal;
            
            let widthPct = Math.min(total * 100, 100);
            bar.style.width = widthPct + '%';

            // Cek persis 1.0000 (menggunakan Epsilon untuk toleransi float js)
            if (Math.abs(total - 1.0) < 0.00005) {
                display.className = 'font-weight-bold text-success';
                bar.className = 'progress-bar bg-success';
                pesan.className = 'mt-2 d-block text-center font-weight-bold text-success';
                pesan.innerHTML = '✅ Bobot valid! Siap disimpan.';
                btnSimpan.removeAttribute('disabled');
            } else {
                display.className = 'font-weight-bold text-danger';
                bar.className = 'progress-bar bg-danger';
                pesan.className = 'mt-2 d-block text-center font-weight-bold text-danger';
                pesan.innerHTML = '❌ Total harus 1.0000. Saat ini: ' + formattedTotal;
                btnSimpan.setAttribute('disabled', 'true');
            }
        }

        inputs.forEach(input => {
            input.addEventListener('input', calcTotal);
        });

        // Trigger on modal open
        $('#modalAturBobot').on('shown.bs.modal', function () {
            calcTotal();
        });
        
        calcTotal(); // Initial run
    });
</script>
<?= $this->endSection() ?>