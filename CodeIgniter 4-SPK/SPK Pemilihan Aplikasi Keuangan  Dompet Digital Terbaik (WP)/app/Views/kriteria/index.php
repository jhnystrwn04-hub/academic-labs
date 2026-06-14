<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .btn-indigo { background-color: #4f46e5; color: white; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .btn-outline-indigo { color: #4f46e5; border-color: #4f46e5; }
    .btn-outline-indigo:hover { background-color: #4f46e5; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid">
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-custom h-100 bg-indigo">
                <div class="card-body text-center">
                    <i class="fas fa-list fa-2x mb-2"></i>
                    <h5 class="m-0">Total Kriteria</h5>
                    <h2 class="font-weight-bold m-0"><?= $jumlahKriteria ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 <?= abs($totalBobot - 1.0) <= 0.0001 ? 'bg-success text-white' : 'bg-danger text-white' ?>">
                <div class="card-body text-center">
                    <i class="fas fa-balance-scale fa-2x mb-2"></i>
                    <h5 class="m-0">Total Bobot</h5>
                    <h2 class="font-weight-bold m-0"><?= number_format($totalBobot, 4) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom h-100 bg-light border">
                <div class="card-body text-center d-flex flex-column justify-content-center align-items-center">
                    <h5 class="text-muted">Status Validasi</h5>
                    <?php if(abs($totalBobot - 1.0) <= 0.0001): ?>
                        <span class="badge badge-success px-4 py-2" style="font-size: 1.2rem;">âœ… Valid</span>
                    <?php else: ?>
                        <span class="badge badge-danger px-4 py-2" style="font-size: 1.2rem;">âŒ Perlu Diperbaiki</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="d-flex justify-content-between mb-1">
            <span class="font-weight-bold">Alokasi Bobot Total: <?= number_format($totalBobot, 4) ?> / 1.0000</span>
        </div>
        <div class="progress shadow-sm" style="height: 12px; border-radius: 6px;">
            <div class="progress-bar <?= abs($totalBobot - 1.0) <= 0.0001 ? 'bg-success' : 'bg-danger' ?>" 
                 style="width: <?= min($totalBobot * 100, 100) ?>%"></div>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="m-0 font-weight-bold text-indigo">Data Kriteria</h5>
            <div>
                <button class="btn btn-outline-indigo btn-sm mr-2" data-toggle="modal" data-target="#modalAturBobot" style="border-radius: 8px;">
                    <i class="fas fa-balance-scale"></i> Atur Bobot
                </button>
                <a href="<?= base_url('kriteria/create') ?>" class="btn btn-indigo btn-sm" style="border-radius: 8px;">
                    <i class="fas fa-plus"></i> Tambah Kriteria
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle m-0">
                    <thead class="bg-light">
                        <tr>
                            <th>No/Urutan</th>
                            <th>Kode</th>
                            <th>Nama Kriteria</th>
                            <th width="20%">Bobot</th>
                            <th>Jenis</th>
                            <th>Satuan</th>
                            <th class="text-center">Jml Konversi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $k): ?>
                        <tr>
                            <td class="font-weight-bold text-center"><?= esc($k['urutan']) ?></td>
                            <td><span class="badge badge-light border"><?= esc($k['kode_kriteria']) ?></span></td>
                            <td class="font-weight-bold"><?= esc($k['nama_kriteria']) ?></td>
                            <td>
                                <div>
                                    <span class="font-weight-bold"><?= number_format($k['bobot'], 4) ?></span>
                                    <div class="progress mt-1" style="height:4px; border-radius:2px;">
                                        <div class="progress-bar bg-indigo" style="width:<?= $k['bobot']*100 ?>%"></div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge <?= strtolower($k['jenis']) == 'benefit' ? 'badge-success' : 'badge-warning' ?>">
                                    <?= ucfirst(esc($k['jenis'])) ?>
                                </span>
                            </td>
                            <td><?= esc($k['satuan']) ?: '-' ?></td>
                            <td class="text-center"><span class="badge badge-dark"><?= count($k['konversi']) ?></span></td>
                            <td class="text-center">
                                <a href="<?= base_url('kriteria/konversi/'.$k['id']) ?>" class="btn btn-info btn-sm" title="Atur Konversi" style="border-radius: 6px;"><i class="fas fa-table"></i></a>
                                <a href="<?= base_url('kriteria/edit/'.$k['id']) ?>" class="btn btn-warning btn-sm" title="Edit" style="border-radius: 6px;"><i class="fas fa-edit"></i></a>
                                <form action="<?= base_url('kriteria/delete/'.$k['id']) ?>" method="post" class="d-inline"
                                      data-confirm-swal
                                      data-title="Hapus Kriteria?"
                                      data-text="Kriteria '<?= esc($k['nama_kriteria']) ?>' beserta semua aturan konversinya akan dihapus permanen."
                                      data-confirm-btn="Ya, Hapus!">
                                    <button type="submit" class="btn btn-danger btn-sm" title="Hapus" style="border-radius: 6px;"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAturBobot" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: none;">
            <div class="modal-header bg-indigo text-white" style="border-radius: 12px 12px 0 0;">
                <h5 class="modal-title m-0">âš– Atur Distribusi Bobot Kriteria</h5>
                <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
            </div>
            <form action="<?= base_url('kriteria/update-bobot-batch') ?>" method="post">
                <div class="modal-body">
                    <div class="alert alert-info border-0" style="border-radius: 8px;">
                        <i class="fas fa-info-circle"></i> Total bobot harus persis <strong>1.0000</strong>. Gunakan 4 angka desimal.
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead class="bg-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Kriteria</th>
                                    <th>Jenis</th>
                                    <th width="30%">Input Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($kriteria as $k): ?>
                                <tr>
                                    <td class="align-middle"><span class="badge badge-light border"><?= $k['kode_kriteria'] ?></span></td>
                                    <td class="align-middle"><?= $k['nama_kriteria'] ?></td>
                                    <td class="align-middle"><span class="badge <?= strtolower($k['jenis']) == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst($k['jenis']) ?></span></td>
                                    <td>
                                        <input type="number" name="bobot[<?= $k['id'] ?>]" step="0.0001" min="0" max="1" value="<?= (float)$k['bobot'] ?>" class="form-control bobot-input text-center font-weight-bold" style="border-radius: 8px;">
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3 p-3 rounded" id="totalBobotDisplay" style="background:#f8f9fa; border: 1px solid #e5e7eb;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark">Total Bobot Kalkulasi:</span>
                            <span id="totalBobotNilai" class="font-weight-bold" style="font-size: 1.8rem;">0.0000</span>
                        </div>
                        <div class="progress mt-2" style="height:10px; border-radius:5px;">
                            <div id="totalBobotBar" class="progress-bar" style="width:0%"></div>
                        </div>
                        <small id="totalBobotPesan" class="mt-2 d-block text-center font-weight-bold"></small>
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-radius: 0 0 12px 12px;">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
                    <button type="submit" class="btn btn-success" id="btnSimpanBobot" style="border-radius: 8px;" disabled><i class="fas fa-save"></i> Simpan Bobot</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const inputs = document.querySelectorAll('.bobot-input');
    const displayNilai = document.getElementById('totalBobotNilai');
    const displayBar = document.getElementById('totalBobotBar');
    const displayPesan = document.getElementById('totalBobotPesan');
    const btnSimpan = document.getElementById('btnSimpanBobot');

    function calculateTotal() {
        let total = 0;
        inputs.forEach(input => {
            let val = parseFloat(input.value);
            if(!isNaN(val)) total += val;
        });

        displayNilai.textContent = total.toFixed(4);
        
        let isValid = Math.abs(total - 1.0) < 0.00005;

        if(isValid) {
            displayNilai.className = 'font-weight-bold text-success';
            displayBar.className = 'progress-bar bg-success';
            displayBar.style.width = '100%';
            displayPesan.className = 'mt-2 d-block text-center font-weight-bold text-success';
            displayPesan.innerHTML = 'âœ… Bobot valid! Siap disimpan.';
            btnSimpan.removeAttribute('disabled');
        } else {
            displayNilai.className = 'font-weight-bold text-danger';
            displayBar.className = 'progress-bar bg-danger';
            displayBar.style.width = Math.min(total * 100, 100) + '%';
            displayPesan.className = 'mt-2 d-block text-center font-weight-bold text-danger';
            displayPesan.innerHTML = `âŒ Total harus 1.0000. Saat ini: ${total.toFixed(4)}`;
            btnSimpan.setAttribute('disabled', 'true');
        }
    }

    inputs.forEach(input => {
        input.addEventListener('input', calculateTotal);
    });

    // Run once on load
    calculateTotal();
});
</script>
<?= $this->endSection() ?>

