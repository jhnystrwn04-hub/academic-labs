<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .btn-indigo { background-color: #4f46e5; color: #fff; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: #fff; }
    .btn-outline-indigo { border-color: #4f46e5; color: #4f46e5; }
    .btn-outline-indigo:hover { background-color: #4f46e5; color: #fff; }
    .card { border-radius: 12px; border: none; }
    .btn { border-radius: 8px; }
    .table-responsive { border-radius: 12px; overflow: hidden; }
</style>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card shadow-sm h-100 border-left-indigo" style="border-left: 4px solid #4f46e5;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-indigo text-uppercase mb-1">Total Kriteria</div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800"><?= $jumlahKriteria ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list fa-2x text-gray-300" style="opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3 mb-md-0">
            <?php $isBobotValid = abs($totalBobot - 1.0) < 0.0001; ?>
            <div class="card shadow-sm h-100" style="border-left: 4px solid <?= $isBobotValid ? '#1cc88a' : '#e74a3b' ?>;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1 text-<?= $isBobotValid ? 'success' : 'danger' ?>">Total Distribusi Bobot</div>
                            <div class="h3 mb-0 font-weight-bold text-<?= $isBobotValid ? 'success' : 'danger' ?>"><?= number_format($totalBobot, 4) ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-balance-scale fa-2x text-gray-300" style="opacity: 0.3;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm h-100" style="border-left: 4px solid <?= $isBobotValid ? '#1cc88a' : '#e74a3b' ?>;">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-uppercase mb-1 text-<?= $isBobotValid ? 'success' : 'danger' ?>">Status Kelayakan</div>
                            <div class="h4 mb-0 font-weight-bold">
                                <?php if ($isBobotValid): ?>
                                    <span class="badge badge-success px-3 py-2"><i class="fas fa-check-circle"></i> Valid</span>
                                <?php else: ?>
                                    <span class="badge badge-danger px-3 py-2"><i class="fas fa-times-circle"></i> Perlu Diperbaiki</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between mb-1">
                <span class="font-weight-bold text-dark">Alokasi Bobot Total: <?= number_format($totalBobot, 4) ?> / 1.0000</span>
                <span class="font-weight-bold <?= $isBobotValid ? 'text-success' : 'text-danger' ?>"><?= min(round($totalBobot * 100, 2), 100) ?>%</span>
            </div>
            <div class="progress shadow-sm" style="height: 12px; border-radius: 6px;">
                <div class="progress-bar <?= $isBobotValid ? 'bg-success' : 'bg-danger' ?>" role="progressbar" style="width: <?= min($totalBobot * 100, 100) ?>%"></div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-indigo">Manajemen Kriteria Penilaian</h5>
            <div>
                <button type="button" class="btn btn-outline-indigo btn-sm shadow-sm font-weight-bold mr-2" data-toggle="modal" data-target="#modalAturBobot">
                    <i class="fas fa-balance-scale"></i> Atur Bobot
                </button>
                <a href="<?= base_url('kriteria/create') ?>" class="btn btn-indigo btn-sm shadow-sm font-weight-bold">
                    <i class="fas fa-plus"></i> Tambah Kriteria
                </a>
            </div>
        </div>
        <div class="card-body">
            
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="table-responsive shadow-sm">
                <table class="table table-striped table-hover m-0">
                    <thead class="bg-indigo text-white">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="20%">Nama Kriteria</th>
                            <th width="15%">Bobot</th>
                            <th width="10%">Jenis</th>
                            <th width="10%">Satuan</th>
                            <th class="text-center" width="10%">Jml Konversi</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($kriteria)): ?>
                            <tr><td colspan="8" class="text-center py-4">Data kriteria tidak ditemukan.</td></tr>
                        <?php else: ?>
                            <?php $no = 1; foreach ($kriteria as $k): ?>
                                <tr>
                                    <td class="text-center align-middle"><?= $no++ ?></td>
                                    <td class="align-middle"><span class="badge badge-light border border-secondary"><?= esc($k['kode_kriteria']) ?></span></td>
                                    <td class="align-middle font-weight-bold text-dark"><?= esc($k['nama_kriteria']) ?></td>
                                    <td class="align-middle">
                                        <div>
                                            <span class="font-weight-bold"><?= number_format($k['bobot'], 4) ?></span>
                                            <div class="progress mt-1 shadow-sm" style="height:4px; border-radius:2px;">
                                                <div class="progress-bar bg-indigo" style="width:<?= $k['bobot']*100 ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <?php if ($k['jenis'] == 'benefit'): ?>
                                            <span class="badge badge-success px-2 py-1"><i class="fas fa-arrow-up"></i> Benefit</span>
                                        <?php else: ?>
                                            <span class="badge badge-warning text-dark px-2 py-1"><i class="fas fa-arrow-down"></i> Cost</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle"><?= esc($k['satuan'] ?: '-') ?></td>
                                    <td class="text-center align-middle">
                                        <span class="badge badge-dark px-2 py-1"><?= count($k['konversi']) ?></span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <a href="<?= base_url('kriteria/konversi/' . $k['id']) ?>" class="btn btn-info btn-sm shadow-sm" title="Data Konversi"><i class="fas fa-table"></i></a>
                                        <a href="<?= base_url('kriteria/edit/' . $k['id']) ?>" class="btn btn-warning btn-sm shadow-sm text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                        
                                        <form action="<?= base_url('kriteria/delete/' . $k['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kriteria <?= esc($k['nama_kriteria']) ?>? Aturan konversi juga akan terhapus.')">
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAturBobot" tabindex="-1" role="dialog" aria-labelledby="modalAturBobotLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 12px; border: none;">
            <div class="modal-header bg-white border-bottom-0">
                <h5 class="modal-title font-weight-bold text-indigo" id="modalAturBobotLabel">⚖ Atur Distribusi Bobot Kriteria</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('kriteria/update-bobot-batch') ?>" method="POST">
                <div class="modal-body bg-light">
                    <div class="alert alert-info border-0 shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-info-circle"></i> Total seluruh bobot kriteria harus dipastikan <strong>persis 1.0000</strong>. Gunakan 4 angka desimal.
                    </div>

                    <div class="table-responsive shadow-sm" style="border-radius: 8px;">
                        <table class="table table-bordered bg-white m-0">
                            <thead class="bg-indigo text-white">
                                <tr>
                                    <th width="15%">Kode</th>
                                    <th width="45%">Nama Kriteria</th>
                                    <th width="15%" class="text-center">Jenis</th>
                                    <th width="25%">Input Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kriteria as $k): ?>
                                    <tr>
                                        <td class="font-weight-bold align-middle"><?= esc($k['kode_kriteria']) ?></td>
                                        <td class="align-middle"><?= esc($k['nama_kriteria']) ?></td>
                                        <td class="text-center align-middle">
                                            <span class="badge <?= ($k['jenis'] == 'benefit') ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst(esc($k['jenis'])) ?></span>
                                        </td>
                                        <td class="align-middle p-2">
                                            <input type="number" name="bobot[<?= $k['id'] ?>]" step="0.0001" min="0" max="1" value="<?= esc($k['bobot']) ?>" class="form-control form-control-sm text-center bobot-input bg-light font-weight-bold border-0 shadow-sm" style="border-radius:6px;">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 shadow-sm" id="totalBobotDisplay" style="background:#fff; border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-muted">Total Bobot:</span>
                            <span id="totalBobotNilai" class="font-weight-bold text-dark" style="font-size: 1.8rem;">0.0000</span>
                        </div>
                        <div class="progress mt-2 shadow-sm" style="height:10px; border-radius:5px;">
                            <div id="totalBobotBar" class="progress-bar" style="width:0%"></div>
                        </div>
                        <small id="totalBobotPesan" class="mt-2 d-block text-center font-weight-bold text-dark"></small>
                    </div>

                </div>
                <div class="modal-footer border-top-0 bg-white">
                    <button type="button" class="btn btn-secondary shadow-sm" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success shadow-sm font-weight-bold" id="btnSimpanBobot" disabled><i class="fas fa-save"></i> Simpan Bobot</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const inputs = document.querySelectorAll('.bobot-input');
    const totalDisplay = document.getElementById('totalBobotNilai');
    const totalBar = document.getElementById('totalBobotBar');
    const totalPesan = document.getElementById('totalBobotPesan');
    const btnSimpan = document.getElementById('btnSimpanBobot');

    function calculateTotal() {
        let total = 0;
        inputs.forEach(input => {
            let val = parseFloat(input.value);
            if (!isNaN(val)) total += val;
        });

        totalDisplay.innerText = total.toFixed(4);
        let width = Math.min(total * 100, 100);

        if (Math.abs(total - 1.0) < 0.00005) { // valid if 1.0000
            totalDisplay.className = "font-weight-bold text-success";
            totalBar.className = "progress-bar bg-success";
            totalBar.style.width = "100%";
            totalPesan.innerText = "✅ Bobot valid! Siap disimpan.";
            totalPesan.className = "mt-2 d-block text-center font-weight-bold text-success";
            btnSimpan.removeAttribute('disabled');
        } else {
            totalDisplay.className = "font-weight-bold text-danger";
            totalBar.className = "progress-bar bg-danger";
            totalBar.style.width = width + "%";
            totalPesan.innerText = "❌ Total bobot harus persis 1.0000. Saat ini: " + total.toFixed(4);
            totalPesan.className = "mt-2 d-block text-center font-weight-bold text-danger";
            btnSimpan.setAttribute('disabled', 'true');
        }
    }

    inputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });

    // Initial calculation on modal open
    $('#modalAturBobot').on('shown.bs.modal', function () {
        calculateTotal();
    });
});
</script>
<?= $this->endSection() ?>
