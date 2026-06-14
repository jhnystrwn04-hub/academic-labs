<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<?php
function getBadgeKategoriHistory($nilai) {
    if ($nilai > 0.05) return '<span class="badge badge-success px-3 py-1">Sangat Direkomendasikan</span>';
    if ($nilai > 0.02) return '<span class="badge badge-info px-3 py-1">Direkomendasikan</span>';
    if ($nilai > 0)    return '<span class="badge badge-warning px-3 py-1 text-dark">Dipertimbangkan</span>';
    return '<span class="badge badge-secondary px-3 py-1">Kurang Sesuai</span>';
}
function getColorBarHistory($nilai) {
    if ($nilai > 0.05) return 'bg-success';
    if ($nilai > 0.02) return 'bg-info';
    if ($nilai > 0)    return 'bg-warning';
    return 'bg-secondary';
}
?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .btn { border-radius: 8px; }
    .card { border-radius: 12px; border: none; }
    .table-responsive { border-radius: 8px; overflow: hidden; }
    .rank-1 { background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b !important; }
    .rank-2 { background: linear-gradient(90deg, #f8fafc 0%, #e2e8f0 100%); border-left: 4px solid #94a3b8 !important; }
    .rank-3 { background: linear-gradient(90deg, #ffedd5 0%, #fed7aa 100%); border-left: 4px solid #b45309 !important; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="m-0 font-weight-bold text-dark"><i class="fas fa-search-location text-indigo"></i> Detail Riwayat Ranking</h4>
            <p class="text-muted m-0">Menampilkan hasil akhir perhitungan pada periode tersebut.</p>
        </div>
        <div>
            <a href="<?= base_url('history') ?>" class="btn btn-light shadow-sm border mr-2"><i class="fas fa-arrow-left"></i> Kembali</a>
            <a href="<?= base_url('history/export/' . $history['id']) ?>" class="btn btn-outline-danger shadow-sm bg-white font-weight-bold"><i class="fas fa-file-pdf"></i> Export PDF</a>
        </div>
    </div>

    <div class="card shadow-sm mb-4 border-left-indigo" style="border-left: 4px solid #4f46e5;">
        <div class="card-body py-3 px-4">
            <div class="row align-items-center">
                <div class="col-md-3 mb-2 mb-md-0 border-right">
                    <small class="text-muted d-block font-weight-bold text-uppercase">Tanggal Proses</small>
                    <span class="font-weight-bold text-dark" style="font-size: 1.1rem;"><?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></span>
                </div>
                <div class="col-md-3 mb-2 mb-md-0 border-right">
                    <small class="text-muted d-block font-weight-bold text-uppercase">Metode</small>
                    <span class="font-weight-bold text-indigo" style="font-size: 1.1rem;"><i class="fas fa-brain"></i> MOORA</span>
                </div>
                <div class="col-md-3 mb-2 mb-md-0 border-right">
                    <small class="text-muted d-block font-weight-bold text-uppercase">Total Alternatif</small>
                    <span class="font-weight-bold text-dark" style="font-size: 1.1rem;"><?= $history['jumlah_alternatif'] ?> Toko</span>
                </div>
                <div class="col-md-3">
                    <small class="text-muted d-block font-weight-bold text-uppercase">Parameter Kriteria</small>
                    <span class="font-weight-bold text-dark" style="font-size: 1.1rem;"><?= $history['jumlah_kriteria'] ?> Kriteria</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm" style="border: 1px solid #e0e7ff;">
        <div class="card-body p-0">
            <div class="table-responsive m-0">
                <table class="table table-hover m-0">
                    <thead class="bg-indigo text-white">
                        <tr>
                            <th class="text-center" width="15%">Peringkat</th>
                            <th width="15%">Kode</th>
                            <th width="35%">Nama Toko Sembako</th>
                            <th width="20%">Skor (Yi)</th>
                            <th class="text-center" width="15%">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ranking as $r): ?>
                            <?php 
                                $rowClass = '';
                                $rankHtml = '';
                                if ($r['ranking'] == 1) {
                                    $rowClass = 'rank-1';
                                    $rankHtml = '<span style="font-size:1.5rem;">🥇</span> <span class="badge badge-warning px-2 py-1 ml-1 text-dark" style="border-radius:50%;">1</span>';
                                } elseif ($r['ranking'] == 2) {
                                    $rowClass = 'rank-2';
                                    $rankHtml = '<span style="font-size:1.5rem;">🥈</span> <span class="badge badge-secondary px-2 py-1 ml-1" style="border-radius:50%;">2</span>';
                                } elseif ($r['ranking'] == 3) {
                                    $rowClass = 'rank-3';
                                    $rankHtml = '<span style="font-size:1.5rem;">🥉</span> <span class="badge px-2 py-1 ml-1 text-white" style="background-color:#d97706; border-radius:50%;">3</span>';
                                } else {
                                    $rankHtml = '<span class="badge badge-light border text-muted px-3 py-2" style="border-radius:8px;font-size:1rem;">'.$r['ranking'].'</span>';
                                }
                                $barWidth = max(min(($r['nilai_preferensi'] + 0.5) * 100, 100), 0);
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td class="text-center align-middle"><?= $rankHtml ?></td>
                                <td class="align-middle"><span class="badge badge-dark"><?= esc($r['kode_toko']) ?></span></td>
                                <td class="align-middle font-weight-bold"><?= esc($r['nama_toko']) ?></td>
                                <td class="align-middle">
                                    <div class="font-weight-bold text-indigo mb-1" style="font-size: 1.1rem;">
                                        <?= number_format($r['nilai_preferensi'], 4) ?>
                                    </div>
                                    <div class="progress bg-light" style="height: 5px; border-radius: 3px;">
                                        <div class="progress-bar <?= getColorBarHistory($r['nilai_preferensi']) ?>" style="width: <?= $barWidth ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center align-middle">
                                    <?= getBadgeKategoriHistory($r['nilai_preferensi']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
