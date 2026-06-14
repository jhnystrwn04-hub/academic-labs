<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .btn-outline-indigo { border-color: #4f46e5; color: #4f46e5; border-radius: 8px; }
    .btn-outline-indigo:hover { background-color: #4f46e5; color: white; }
    .card-custom { border-radius: 12px; border: 0; }
    .bg-indigo { background-color: #4f46e5 !important; }
    .text-indigo { color: #4f46e5 !important; }
</style>

<div class="container-fluid py-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 8px;">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 8px;">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-custom shadow-sm bg-indigo text-white h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 opacity-75">Total Kriteria</h6>
                        <h2 class="m-0 font-weight-bold"><?= $jumlahKriteria ?></h2>
                    </div>
                    <i class="fas fa-list fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-muted">Total Bobot Sistem</h6>
                        <h2 class="m-0 font-weight-bold <?= abs($totalBobot - 1.0) < 0.0001 ? 'text-success' : 'text-danger' ?>">
                            <?= number_format($totalBobot, 4) ?>
                        </h2>
                    </div>
                    <i class="fas fa-balance-scale fa-3x text-light"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-custom shadow-sm h-100">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="mb-1 text-muted">Status Validasi Bobot</h6>
                        <?php if (abs($totalBobot - 1.0) < 0.0001) : ?>
                            <h3 class="m-0 font-weight-bold text-success"><i class="fas fa-check-circle mr-2"></i>Valid</h3>
                        <?php else : ?>
                            <h3 class="m-0 font-weight-bold text-danger"><i class="fas fa-times-circle mr-2"></i>Perbaiki</h3>
                        <?php endif; ?>
                    </div>
                    <i class="fas fa-shield-alt fa-3x text-light"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-sm mb-4">
        <div class="card-body py-3">
            <div class="d-flex justify-content-between mb-1">
                <small class="font-weight-bold text-dark">Alokasi Bobot Total: <?= number_format($totalBobot, 4) ?> / 1.0000</small>
                <small class="font-weight-bold <?= abs($totalBobot - 1.0) < 0.0001 ? 'text-success' : 'text-danger' ?>"><?= min($totalBobot * 100, 100) ?>%</small>
            </div>
            <div class="progress shadow-sm" style="height: 10px; border-radius: 5px;">
                <div class="progress-bar <?= abs($totalBobot - 1.0) < 0.0001 ? 'bg-success' : 'bg-danger' ?>" role="progressbar" style="width: <?= min($totalBobot * 100, 100) ?>%"></div>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
            <h5 class="m-0 font-weight-bold text-dark">Manajemen Data Kriteria</h5>
            <div>
                <button type="button" class="btn btn-outline-indigo mr-2 shadow-sm font-weight-bold" data-toggle="modal" data-target="#modalAturBobot">
                    <i class="fas fa-balance-scale mr-1"></i> Atur Bobot
                </button>
                <a href="<?= base_url('kriteria/create') ?>" class="btn btn-indigo shadow-sm font-weight-bold">
                    <i class="fas fa-plus-circle mr-1"></i> Tambah Kriteria
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th width="50" class="text-center">No</th>
                            <th width="80">Kode</th>
                            <th>Nama Kriteria</th>
                            <th width="150">Bobot</th>
                            <th width="100">Jenis</th>
                            <th width="100">Satuan</th>
                            <th width="120" class="text-center">Jml Konversi</th>
                            <th width="150" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kriteria as $k) : ?>
                            <tr>
                                <td class="text-center font-weight-bold text-muted"><?= $no++ ?></td>
                                <td><span class="badge badge-primary py-1 px-2"><?= esc($k['kode_kriteria']) ?></span></td>
                                <td class="font-weight-bold text-dark"><?= esc($k['nama_kriteria']) ?></td>
                                <td>
                                    <div>
                                        <span class="font-weight-bold"><?= number_format($k['bobot'], 4) ?></span>
                                        <div class="progress mt-1 shadow-sm" style="height:4px; border-radius:2px;">
                                            <div class="progress-bar bg-indigo" style="width:<?= $k['bobot'] * 100 ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge badge-<?= $k['jenis'] == 'benefit' ? 'success' : 'warning' ?> text-capitalize py-1 px-2">
                                        <?= esc($k['jenis']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small font-weight-bold"><?= esc($k['satuan'] ?? '-') ?></td>
                                <td class="text-center">
                                    <span class="badge badge-light border px-2 py-1"><?= count($k['konversi']) ?> Baris</span>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="<?= base_url('kriteria/konversi/' . $k['id']) ?>" class="btn btn-info btn-sm text-white" title="Atur Aturan Konversi" style="border-radius: 8px 0 0 8px;">
                                            <i class="fas fa-table"></i>
                                        </a>
                                        <a href="<?= base_url('kriteria/edit/' . $k['id']) ?>" class="btn btn-warning btn-sm text-white" title="Edit Kriteria">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form id="form-hapus-kriteria-<?= $k['id'] ?>" action="<?= base_url('kriteria/delete/' . $k['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="button" class="btn btn-danger btn-sm" style="border-radius: 0 8px 8px 0;" title="Hapus Kriteria" onclick="confirmDeleteKriteria(<?= $k['id'] ?>)">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAturBobot" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius: 12px; border: 0;">
            <div class="modal-header bg-light" style="border-radius: 12px 12px 0 0;">
                <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-balance-scale text-indigo mr-2"></i>Atur Distribusi Bobot Kriteria</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="<?= base_url('kriteria/update-bobot-batch') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="alert alert-info border-0 shadow-sm small" style="border-radius: 8px;">
                        <i class="fas fa-info-circle mr-2"></i> Total distribusi dari seluruh bobot harus berjumlah persis <strong>1.0000</strong>. Gunakan format desimal (contoh: 0.25).
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th width="80" class="text-center">Kode</th>
                                    <th>Nama Kriteria</th>
                                    <th width="100" class="text-center">Jenis</th>
                                    <th width="150" class="text-center">Input Bobot</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($kriteria as $k) : ?>
                                    <tr>
                                        <td class="text-center font-weight-bold align-middle"><?= esc($k['kode_kriteria']) ?></td>
                                        <td class="align-middle font-weight-bold text-dark"><?= esc($k['nama_kriteria']) ?></td>
                                        <td class="text-center align-middle">
                                            <span class="badge badge-<?= $k['jenis'] == 'benefit' ? 'success' : 'warning' ?>"><?= esc($k['jenis']) ?></span>
                                        </td>
                                        <td>
                                            <input type="number" name="bobot[<?= $k['id'] ?>]" step="0.0001" min="0" max="1" value="<?= number_format($k['bobot'], 4, '.', '') ?>" class="form-control bobot-input text-center font-weight-bold text-indigo" required style="border-radius: 6px;">
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 p-3 shadow-sm" id="totalBobotDisplay" style="background:#f8f9fa; border-radius: 8px;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark">Kalkulasi Total Bobot:</span>
                            <span id="totalBobotNilai" class="font-weight-bold" style="font-size: 1.8rem; transition: color 0.3s;">0.0000</span>
                        </div>
                        <div class="progress mt-2 bg-white" style="height:12px; border-radius:6px; box-shadow: inset 0 1px 2px rgba(0,0,0,.1);">
                            <div id="totalBobotBar" class="progress-bar progress-bar-striped progress-bar-animated" style="width:0%; transition: width 0.3s, background-color 0.3s;"></div>
                        </div>
                        <small id="totalBobotPesan" class="mt-2 d-block text-center font-weight-bold"></small>
                    </div>
                </div>
                <div class="modal-footer bg-light" style="border-radius: 0 0 12px 12px;">
                    <button type="button" class="btn btn-secondary font-weight-bold shadow-sm" style="border-radius: 8px;" data-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSimpanBobot" class="btn btn-success font-weight-bold shadow-sm px-4" style="border-radius: 8px;" disabled>
                        <i class="fas fa-save mr-2"></i>Simpan Perubahan Bobot
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.bobot-input');
        const displayNilai = document.getElementById('totalBobotNilai');
        const displayBar = document.getElementById('totalBobotBar');
        const displayPesan = document.getElementById('totalBobotPesan');
        const btnSimpan = document.getElementById('btnSimpanBobot');

        function calculateTotal() {
            let total = 0.0;
            inputs.forEach(input => {
                let val = parseFloat(input.value);
                if (!isNaN(val)) total += val;
            });

            let displayValue = total.toFixed(4);
            displayNilai.innerText = displayValue;
            
            // Tolerance matching for floating point 1.0000
            if (Math.abs(total - 1.0) < 0.00005) {
                displayNilai.className = 'font-weight-bold text-success';
                displayBar.className = 'progress-bar bg-success';
                displayBar.style.width = '100%';
                displayPesan.innerHTML = '<i class="fas fa-check-circle"></i> Komposisi Bobot Valid! Siap disimpan.';
                displayPesan.className = 'mt-2 d-block text-center font-weight-bold text-success';
                btnSimpan.disabled = false;
            } else {
                displayNilai.className = 'font-weight-bold text-danger';
                displayBar.className = 'progress-bar bg-danger';
                displayBar.style.width = Math.min(total * 100, 100) + '%';
                displayPesan.innerHTML = '<i class="fas fa-exclamation-triangle"></i> Total bobot harus 1.0000. Selisih: ' + Math.abs(1.0 - total).toFixed(4);
                displayPesan.className = 'mt-2 d-block text-center font-weight-bold text-danger';
                btnSimpan.disabled = true;
            }
        }

        inputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        // Trigger on load if modal is opened
        $('#modalAturBobot').on('shown.bs.modal', function () {
            calculateTotal();
        });
    });

    function confirmDeleteKriteria(id) {
        Swal.fire({
            title: 'Hapus Kriteria?',
            text: 'Seluruh aturan konversi di dalamnya akan ikut terhapus secara permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('form-hapus-kriteria-' + id).submit();
            }
        });
    }
</script>
<?= $this->endSection() ?>