<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
function getBadgeNilai($nilai) {
    if ($nilai >= 0.20) return '<span class="badge badge-success px-2 py-1 w-100">Sangat Direkomendasikan</span>';
    if ($nilai >= 0.10) return '<span class="badge badge-info px-2 py-1 w-100">Direkomendasikan</span>';
    if ($nilai >= 0.05) return '<span class="badge badge-warning text-dark px-2 py-1 w-100">Cukup Direkomendasikan</span>';
    return '<span class="badge badge-secondary px-2 py-1 w-100">Kurang Direkomendasikan</span>';
}

function getProgressColor($nilai) {
    if ($nilai >= 0.20) return 'bg-success';
    if ($nilai >= 0.10) return 'bg-info';
    if ($nilai >= 0.05) return 'bg-warning';
    return 'bg-secondary';
}
?>

<style>
    .btn-primer { background-color: #0ba360; color: white; border: none; }
    .btn-primer:hover { background-color: #09874f; color: white; }
    .text-primer { color: #0ba360; }
    
    /* Gradient Styling untuk Rank 1-3 */
    .rank-row-1 { background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b !important; }
    .rank-row-2 { background: linear-gradient(90deg, #f8fafc 0%, #e2e8f0 100%); border-left: 4px solid #94a3b8 !important; }
    .rank-row-3 { background: linear-gradient(90deg, #ffedd5 0%, #fed7aa 100%); border-left: 4px solid #b45309 !important; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="font-weight-bold text-dark mb-0">Detail Riwayat #<?= $history['id'] ?></h3>
        <div>
            <a href="<?= base_url('history') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px;">
                <i class="fas fa-arrow-left mr-1"></i> Kembali
            </a>
            <a href="<?= base_url('history/export/'.$history['id']) ?>" class="btn btn-outline-danger shadow-sm" style="border-radius: 8px;">
                <i class="fas fa-file-pdf mr-1"></i> Export PDF
            </a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted font-weight-bold text-uppercase">Waktu Kalkulasi</small>
                    <div class="d-flex align-items-center mt-2">
                        <i class="fas fa-calendar-alt text-primer fa-2x mr-3"></i>
                        <div>
                            <h6 class="mb-0 font-weight-bold"><?= date('d M Y', strtotime($history['tanggal_hitung'])) ?></h6>
                            <small class="text-muted"><?= date('H:i:s', strtotime($history['tanggal_hitung'])) ?> WIB</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted font-weight-bold text-uppercase">Total Evaluasi</small>
                    <div class="d-flex align-items-center mt-2">
                        <i class="fas fa-hospital text-primer fa-2x mr-3"></i>
                        <div>
                            <h5 class="mb-0 font-weight-bold"><?= $history['jumlah_alternatif'] ?> Alternatif</h5>
                            <small class="text-muted">Fasilitas Kesehatan</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted font-weight-bold text-uppercase">Parameter Keputusan</small>
                    <div class="d-flex align-items-center mt-2">
                        <i class="fas fa-list-ol text-primer fa-2x mr-3"></i>
                        <div>
                            <h5 class="mb-0 font-weight-bold"><?= $history['jumlah_kriteria'] ?> Kriteria</h5>
                            <small class="text-muted">Faktor Penilaian</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0" style="border-radius: 12px; border: 1px solid #e5e7eb;">
        <div class="card-header bg-white border-bottom pt-4 pb-3">
            <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-trophy text-warning mr-2"></i> Hasil Perangkingan Akhir</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 table-hover align-middle">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th width="15%" class="text-center py-3">RANKING</th>
                            <th width="15%" class="py-3 text-center">KODE</th>
                            <th width="35%" class="py-3">NAMA FASILITAS</th>
                            <th width="20%" class="py-3">NILAI PREFERENSI (V)</th>
                            <th width="15%" class="py-3 text-center">KATEGORI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($ranking)): ?>
                            <tr><td colspan="5" class="text-center py-4">Data hasil perhitungan tidak ditemukan.</td></tr>
                        <?php else: ?>
                            <?php foreach ($ranking as $rank): ?>
                                <?php 
                                    $r = $rank['ranking'];
                                    $rowClass = ($r == 1) ? 'rank-row-1' : (($r == 2) ? 'rank-row-2' : (($r == 3) ? 'rank-row-3' : 'bg-white'));
                                    
                                    $maxV = $ranking[0]['nilai_preferensi'];
                                    $barWidth = $maxV > 0 ? ($rank['nilai_preferensi'] / $maxV * 100) : 0;
                                    $barColor = getProgressColor($rank['nilai_preferensi']);
                                ?>
                                <tr class="<?= $rowClass ?>">
                                    <td class="text-center py-3">
                                        <?php if($r == 1): ?>
                                            <span style="font-size:1.8rem;">🥇</span><span class="badge badge-warning px-2 py-1 ml-1" style="border-radius:50%;font-size:1rem;color:#b45309;">1</span>
                                        <?php elseif($r == 2): ?>
                                            <span style="font-size:1.8rem;">🥈</span><span class="badge badge-secondary px-2 py-1 ml-1" style="border-radius:50%;font-size:1rem;color:#334155;">2</span>
                                        <?php elseif($r == 3): ?>
                                            <span style="font-size:1.8rem;">🥉</span><span class="badge px-2 py-1 ml-1" style="border-radius:50%;font-size:1rem;background-color:#fdba74;color:#9a3412;">3</span>
                                        <?php else: ?>
                                            <span class="badge border border-secondary text-secondary px-3 py-2" style="border-radius: 8px; font-size:1rem;"><?= $r ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-white border shadow-sm px-2 py-1 text-dark"><?= esc($rank['kode_faskes']) ?></span>
                                    </td>
                                    <td class="font-weight-bold" style="font-size: 1.1rem;"><?= esc($rank['nama_faskes']) ?></td>
                                    <td class="py-3 pr-4">
                                        <div class="font-weight-bold text-primer mb-1" style="font-size: 1.2rem;"><?= number_format($rank['nilai_preferensi'], 6) ?></div>
                                        <div class="progress shadow-sm" style="height: 6px; border-radius: 3px; background-color: rgba(0,0,0,0.05);">
                                            <div class="progress-bar <?= $barColor ?>" style="width: <?= $barWidth ?>%"></div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle pr-3">
                                        <?= getBadgeNilai($rank['nilai_preferensi']) ?>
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
<?= $this->endSection() ?>