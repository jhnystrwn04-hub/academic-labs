<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<?php 
    $isValidBobot = (abs($total_bobot - 1.0) < 0.00005); 
?>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-white bg-indigo h-100" style="border-radius: 12px;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-white-50 font-weight-bold mb-1">TOTAL KRITERIA</h6>
                    <h3 class="mb-0 font-weight-bold"><?= $jumlah_kriteria ?></h3>
                </div>
                <i class="fa fa-list fa-3x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100 <?= $isValidBobot ? 'border-left-success' : 'border-left-danger' ?>" style="border-radius: 12px; border-left: 4px solid <?= $isValidBobot ? '#28a745' : '#dc3545' ?>;">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted font-weight-bold mb-1">TOTAL DISTRIBUSI BOBOT</h6>
                    <h3 class="mb-0 font-weight-bold <?= $isValidBobot ? 'text-success' : 'text-danger' ?>"><?= number_format($total_bobot, 4) ?></h3>
                </div>
                <i class="fa fa-balance-scale fa-3x text-muted opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 12px;">
            <div class="card-body d-flex align-items-center justify-content-center text-center">
                <div>
                    <h6 class="text-muted font-weight-bold mb-2">STATUS VALIDASI</h6>
                    <?php if ($isValidBobot): ?>
                        <span class="badge badge-success px-3 py-2" style="font-size: 1rem;"><i class="fa fa-check-circle mr-1"></i> Valid</span>
                    <?php else: ?>
                        <span class="badge badge-danger px-3 py-2" style="font-size: 1rem;"><i class="fa fa-times-circle mr-1"></i> Perlu Diperbaiki</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="font-weight-bold">Alokasi Bobot Total</span>
            <span class="font-weight-bold <?= $isValidBobot ? 'text-success' : 'text-danger' ?>"><?= number_format($total_bobot, 4) ?> / 1.0000</span>
        </div>
        <div class="progress shadow-sm" style="height: 12px; border-radius: 6px;">
            <?php $pct = min((float)$total_bobot * 100, 100); ?>
            <div class="progress-bar <?= $isValidBobot ? 'bg-success' : 'bg-danger' ?>" style="width: <?= $pct ?>%"></div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
        <h5 class="font-weight-bold text-indigo">Data Kriteria SPK</h5>
        <div>
            <button class="btn btn-outline-indigo px-3 mr-2" style="border-radius: 8px;" data-toggle="modal" data-target="#modalAturBobot">⚖ Atur Bobot</button>
            <a href="<?= base_url('kriteria/create') ?>" class="btn btn-indigo text-white px-3" style="border-radius: 8px;">+ Tambah Kriteria</a>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Bobot</th>
                        <th>Jenis</th>
                        <th>Satuan</th>
                        <th>Jml Konversi</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($kriteria as $k): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge badge-light"><?= esc($k['kode_kriteria']) ?></span></td>
                        <td class="font-weight-bold"><?= esc($k['nama_kriteria']) ?></td>
                        <td>
                            <div>
                                <span class="font-weight-bold"><?= number_format($k['bobot'], 4) ?></span>
                                <div class="progress mt-1" style="height:4px; border-radius:2px;">
                                    <div class="progress-bar bg-indigo" style="width:<?= ((float)$k['bobot'])*100 ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td><span class="badge <?= $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= strtoupper($k['jenis']) ?></span></td>
                        <td><?= esc($k['satuan']) ?? '-' ?></td>
                        <td><span class="badge badge-secondary"><?= count($k['konversi']) ?></span></td>
                        <td class="text-center">
                            <a href="<?= base_url('kriteria/konversi/'.$k['id']) ?>" class="btn btn-info btn-sm" title="Atur Konversi"><i class="fa fa-table"></i></a>
                            <a href="<?= base_url('kriteria/edit/'.$k['id']) ?>" class="btn btn-warning btn-sm" title="Edit Kriteria"><i class="fa fa-edit"></i></a>
                            <form action="<?= base_url('kriteria/delete/'.$k['id']) ?>" method="post" class="d-inline" id="form-hapus-<?= $k['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="confirmSwal(event, 'hapus-<?= $k['id'] ?>', 'Hapus kriteria ini? Semua aturan konversi kriteria ini juga akan terhapus.')" title="Hapus"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAturBobot" tabindex="-1" role="dialog" aria-labelledby="modalAturBobotLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content border-0" style="border-radius: 12px;">
      <form action="<?= base_url('kriteria/update-bobot-batch') ?>" method="post">
      <div class="modal-header bg-light border-0">
        <h5 class="modal-title font-weight-bold text-indigo" id="modalAturBobotLabel">⚖ Atur Distribusi Bobot Kriteria</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info py-2 small border-0" style="border-radius: 8px;">
            <i class="fa fa-info-circle"></i> Total bobot harus persis 1.0000. Gunakan 4 angka desimal.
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
                    <?php foreach ($kriteria as $k): ?>
                    <tr>
                        <td class="align-middle"><span class="badge badge-light"><?= esc($k['kode_kriteria']) ?></span></td>
                        <td class="align-middle font-weight-bold"><?= esc($k['nama_kriteria']) ?></td>
                        <td class="align-middle"><span class="badge <?= $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= strtoupper($k['jenis']) ?></span></td>
                        <td>
                            <input type="number" name="bobot[<?= $k['id'] ?>]" step="0.0001" min="0" max="1" value="<?= esc($k['bobot']) ?>" class="form-control bobot-input text-center font-weight-bold" required>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3 p-3 rounded shadow-sm" id="totalBobotDisplay" style="background:#f8f9fa;">
            <div class="d-flex justify-content-between align-items-center">
                <span class="font-weight-bold text-dark">Total Bobot Kalkulasi:</span>
                <span id="totalBobotNilai" class="font-weight-bold" style="font-size: 1.5rem;">0.0000</span>
            </div>
            <div class="progress mt-2" style="height:10px; border-radius:5px;">
                <div id="totalBobotBar" class="progress-bar" style="width:0%"></div>
            </div>
            <small id="totalBobotPesan" class="mt-1 d-block text-center font-weight-bold"></small>
        </div>

      </div>
      <div class="modal-footer border-0">
        <button type="button" class="btn btn-secondary" data-dismiss="modal" style="border-radius: 8px;">Batal</button>
        <button type="submit" id="btnSimpanBobot" class="btn btn-success px-4" style="border-radius: 8px;" disabled>💾 Simpan Bobot</button>
      </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.bobot-input');
        const nilaiDisplay = document.getElementById('totalBobotNilai');
        const barDisplay = document.getElementById('totalBobotBar');
        const pesanDisplay = document.getElementById('totalBobotPesan');
        const btnSubmit = document.getElementById('btnSimpanBobot');

        function calculateTotal() {
            let total = 0;
            inputs.forEach(input => {
                let val = parseFloat(input.value);
                if (!isNaN(val)) {
                    total += val;
                }
            });

            // Format ke 4 desimal
            let totalStr = total.toFixed(4);
            nilaiDisplay.innerText = totalStr;

            // Validasi margin toleransi floating point JavaScript (Math.abs < 0.00005)
            let isExact = Math.abs(total - 1.0) < 0.00005;
            let pct = Math.min(total * 100, 100);

            if (isExact) {
                nilaiDisplay.className = "font-weight-bold text-success";
                barDisplay.className = "progress-bar bg-success";
                barDisplay.style.width = "100%";
                pesanDisplay.innerText = "✅ Bobot valid! Siap disimpan.";
                pesanDisplay.className = "mt-2 d-block text-center font-weight-bold text-success";
                btnSubmit.removeAttribute('disabled');
            } else {
                nilaiDisplay.className = "font-weight-bold text-danger";
                barDisplay.className = "progress-bar bg-danger";
                barDisplay.style.width = pct + "%";
                pesanDisplay.innerText = "❌ Total harus 1.0000. Kekurangan/Kelebihan bobot saat ini!";
                pesanDisplay.className = "mt-2 d-block text-center font-weight-bold text-danger";
                btnSubmit.setAttribute('disabled', 'true');
            }
        }

        inputs.forEach(input => {
            input.addEventListener('input', calculateTotal);
        });

        // Trigger first calculation on modal open
        $('#modalAturBobot').on('shown.bs.modal', function () {
            calculateTotal();
        });
    });
</script>
<?= $this->endSection() ?>