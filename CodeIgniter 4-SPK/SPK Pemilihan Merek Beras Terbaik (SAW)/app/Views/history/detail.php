<?= $this->extend('layouts/main') ?>

<?php
// Inline helper untuk styling badge status
if (!function_exists('getBadgeNilaiLokal')) {
    function getBadgeNilaiLokal($nilai) {
        if ($nilai >= 0.85) return '<span class="badge badge-success px-2 py-1 shadow-sm"><i class="fas fa-star text-warning mr-1"></i>Sangat Direkomendasikan</span>';
        if ($nilai >= 0.70) return '<span class="badge badge-primary px-2 py-1 shadow-sm"><i class="fas fa-thumbs-up mr-1"></i>Direkomendasikan</span>';
        if ($nilai >= 0.50) return '<span class="badge badge-warning text-dark px-2 py-1 shadow-sm">Cukup Baik</span>';
        return '<span class="badge badge-secondary px-2 py-1 shadow-sm">Kurang</span>';
    }
}
?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-outline-danger { border-radius: 8px; font-weight: 600; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    
    /* Styling Tabel Ranking Spesial */
    .rank-row-1 { background: linear-gradient(to right, #fef3c7, #fde68a); border-left: 4px solid #f59e0b !important; }
    .rank-row-2 { background: linear-gradient(to right, #f8fafc, #e2e8f0); border-left: 4px solid #94a3b8 !important; }
    .rank-row-3 { background: linear-gradient(to right, #ffedd5, #fed7aa); border-left: 4px solid #b45309 !important; }
    .rank-medal-text { font-size: 1.5rem; line-height: 1; vertical-align: middle; }
    .rank-badge { border-radius: 50%; width: 22px; height: 22px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.8rem; }
</style>

<div class="container-fluid py-4">

    <div class="card card-custom mb-4">
        <div class="card-body p-4">
            <div class="row align-items-center">
                <div class="col-md-7 mb-3 mb-md-0">
                    <h4 class="font-weight-bold text-dark mb-1">
                        <i class="fas fa-list-alt text-indigo mr-2"></i> Detail Peringkat Histori
                    </h4>
                    <p class="text-muted small mb-0">Rincian data peringkat untuk eksekusi perhitungan ID #<?= esc($history['id']) ?>.</p>
                </div>
                <div class="col-md-5 text-md-right">
                    <a href="<?= base_url('history') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <a href="<?= base_url('history/export/' . $history['id']) ?>" class="btn btn-outline-danger shadow-sm">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row text-center">
                <div class="col-sm-4 border-right mb-3 mb-sm-0">
                    <span class="d-block small text-muted text-uppercase font-weight-bold mb-1">Waktu Eksekusi</span>
                    <h5 class="font-weight-bold text-dark mb-0"><?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></h5>
                </div>
                <div class="col-sm-4 border-right mb-3 mb-sm-0">
                    <span class="d-block small text-muted text-uppercase font-weight-bold mb-1">Jumlah Alternatif</span>
                    <h5 class="font-weight-bold text-indigo mb-0"><?= $history['jumlah_alternatif'] ?> <small class="text-muted">Beras</small></h5>
                </div>
                <div class="col-sm-4">
                    <span class="d-block small text-muted text-uppercase font-weight-bold mb-1">Jumlah Kriteria</span>
                    <h5 class="font-weight-bold text-indigo mb-0"><?= $history['jumlah_kriteria'] ?> <small class="text-muted">Kriteria</small></h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 1.05rem;">
                    <thead class="bg-light text-uppercase text-muted" style="font-size: 0.85rem; letter-spacing: 1px;">
                        <tr>
                            <th class="text-center py-3" width="10%">Peringkat</th>
                            <th class="py-3" width="15%">Kode</th>
                            <th class="py-3" width="30%">Nama Alternatif (Merek Beras)</th>
                            <th class="py-3" width="20%">Skor Preferensi</th>
                            <th class="text-center py-3" width="25%">Kategori Kualitas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ranking as $rank): ?>
                            <?php 
                                $r = $rank['ranking'];
                                $rowClass = '';
                                if ($r == 1) $rowClass = 'rank-row-1';
                                elseif ($r == 2) $rowClass = 'rank-row-2';
                                elseif ($r == 3) $rowClass = 'rank-row-3';
                                
                                $prefValue = $rank['nilai_preferensi'];
                                $pct = min($prefValue * 100, 100);
                                $barColor = 'bg-secondary';
                                if ($prefValue >= 0.8) $barColor = 'bg-success';
                                elseif ($prefValue >= 0.6) $barColor = 'bg-info';
                                elseif ($prefValue >= 0.4) $barColor = 'bg-warning';
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td class="text-center py-3">
                                    <?php if($r == 1): ?>
                                        <span class="rank-medal-text">🥇</span> <span class="badge badge-warning text-dark rank-badge shadow-sm">1</span>
                                    <?php elseif($r == 2): ?>
                                        <span class="rank-medal-text">🥈</span> <span class="badge bg-secondary text-white rank-badge shadow-sm">2</span>
                                    <?php elseif($r == 3): ?>
                                        <span class="rank-medal-text">🥉</span> <span class="badge text-white rank-badge shadow-sm" style="background-color:#d97706;">3</span>
                                    <?php else: ?>
                                        <span class="badge border text-muted rank-badge bg-white"><?= $r ?></span>
                                    <?php endif; ?>
                                </td>
                                <td class="font-weight-bold">
                                    <span class="badge badge-indigo px-2 py-1"><?= esc($rank['kode_beras']) ?></span>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php if(!empty($rank['gambar'])): ?>
                                            <img src="<?= base_url('uploads/beras/'.$rank['gambar']) ?>" class="rounded border bg-white p-1 mr-3 shadow-sm" style="width: 40px; height: 40px; object-fit: contain;">
                                        <?php else: ?>
                                            <div class="rounded border bg-light d-flex align-items-center justify-content-center text-muted mr-3 shadow-sm" style="width: 40px; height: 40px;">
                                                <i class="fas fa-box small"></i>
                                            </div>
                                        <?php endif; ?>
                                        <strong class="text-dark"><?= esc($rank['nama_beras']) ?></strong>
                                    </div>
                                </td>
                                <td>
                                    <div class="font-weight-bold text-indigo" style="font-size: 1.15rem;"><?= number_format($prefValue, 4) ?></div>
                                    <div class="progress mt-1 bg-white shadow-sm" style="height:5px; border-radius:3px; max-width: 80%;">
                                        <div class="progress-bar <?= $barColor ?>" role="progressbar" style="width: <?= $pct ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?= getBadgeNilaiLokal($prefValue) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($ranking)): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">Detail peringkat tidak ditemukan untuk histori ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>