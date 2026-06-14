<?= $this->extend('layouts/main') ?>

<?php
// ==========================================
// INLINE HELPER: Kategori Badge
// Digunakan sebagai fallback jika getBadgeNilai tidak ada
// ==========================================
if (!function_exists('getBadgeNilaiLokal')) {
    function getBadgeNilaiLokal($nilai) {
        if ($nilai >= 0.85) return '<span class="badge badge-success px-2 py-1"><i class="fas fa-star text-warning mr-1"></i>Sangat Direkomendasikan</span>';
        if ($nilai >= 0.70) return '<span class="badge badge-primary px-2 py-1"><i class="fas fa-thumbs-up mr-1"></i>Direkomendasikan</span>';
        if ($nilai >= 0.50) return '<span class="badge badge-warning text-dark px-2 py-1">Cukup Baik</span>';
        return '<span class="badge badge-secondary px-2 py-1">Kurang</span>';
    }
}
?>

<?= $this->section('styles') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; font-weight: 600;}
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .btn-outline-indigo { border: 2px solid #d97706; color: #d97706; border-radius: 8px; font-weight: 600;}
    .btn-outline-indigo:hover { background-color: #d97706; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .table-math th, .table-math td { vertical-align: middle !important; }
    
    /* Styling Tabel Ranking Spesial */
    .rank-row-1 { background: linear-gradient(to right, #fef3c7, #fde68a); border-left: 4px solid #f59e0b !important; }
    .rank-row-2 { background: linear-gradient(to right, #f8fafc, #e2e8f0); border-left: 4px solid #94a3b8 !important; }
    .rank-row-3 { background: linear-gradient(to right, #ffedd5, #fed7aa); border-left: 4px solid #b45309 !important; }
    .rank-medal-text { font-size: 1.8rem; line-height: 1; vertical-align: middle; }
    .rank-badge { border-radius: 50%; width: 24px; height: 24px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.85rem; }
    
    .table-responsive::-webkit-scrollbar { height: 8px; }
    .table-responsive::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 4px; }
</style>
<script>
    MathJax = { tex: { inlineMath: [['\\(', '\\)'], ['$', '$']] } };
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">

    <div class="card card-custom bg-white border-bottom mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h4 class="font-weight-bold text-dark mb-1"><i class="fas fa-file-invoice text-indigo mr-2"></i>Laporan Perhitungan SPK</h4>
                <p class="text-muted small mb-0">ID Riwayat: #<?= esc($history['id']) ?> | Dieksekusi pada: <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></p>
            </div>
            <div class="d-flex mt-3 mt-md-0" style="gap:15px;">
                <div class="text-center px-3 border-right">
                    <h5 class="font-weight-bold text-indigo mb-0"><?= $history['jumlah_alternatif'] ?></h5>
                    <small class="text-muted font-weight-bold text-uppercase">Alternatif</small>
                </div>
                <div class="text-center px-3">
                    <h5 class="font-weight-bold text-indigo mb-0"><?= $history['jumlah_kriteria'] ?></h5>
                    <small class="text-muted font-weight-bold text-uppercase">Kriteria</small>
                </div>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-header bg-white border-bottom-0 pt-4">
            <h5 class="font-weight-bold text-dark mb-1">1. Matriks Keputusan Awal \( (X) \)</h5>
            <small class="text-muted">Data nilai konversi kriteria mentah sebelum dilakukan proses normalisasi.</small>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center table-math">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="2" width="5%" class="align-middle">No</th>
                            <th rowspan="2" width="20%" class="align-middle text-left">Nama Alternatif</th>
                            <?php foreach($hasil['kriteria'] as $k): ?>
                                <th>
                                    <span class="text-indigo font-weight-bold"><?= $k['kode_kriteria'] ?></span><br>
                                    <small><?= $k['nama_kriteria'] ?></small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                        <tr style="font-size: 0.8rem; background-color: #f8fafc;">
                            <?php foreach($hasil['kriteria'] as $k): ?>
                                <th>
                                    <?= $k['jenis'] == 'benefit' ? '<span class="badge badge-success px-2">Benefit</span>' : '<span class="badge badge-warning px-2 text-dark">Cost</span>' ?>
                                    <br><span class="text-muted mt-1 d-block">W = <?= floatval($k['bobot']) ?></span>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach($hasil['matriks_awal'] as $berasId => $rowX): ?>
                            <tr>
                                <td class="font-weight-bold"><?= $no++ ?></td>
                                <td class="text-left font-weight-bold text-dark"><?= esc($entitas[$berasId]['nama_beras']) ?></td>
                                <?php foreach($hasil['kriteria'] as $k): ?>
                                    <td><?= number_format($rowX[$k['id']], 4) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot class="font-weight-bold">
                        <tr style="background-color: #d1fae5; color: #065f46;">
                            <td colspan="2" class="text-right">Nilai Maksimal (MAX)</td>
                            <?php foreach($hasil['kriteria'] as $k): ?>
                                <td><?= number_format($hasil['max_per_kriteria'][$k['id']], 4) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr style="background-color: #fee2e2; color: #991b1b;">
                            <td colspan="2" class="text-right">Nilai Minimal (MIN)</td>
                            <?php foreach($hasil['kriteria'] as $k): ?>
                                <td><?= number_format($hasil['min_per_kriteria'][$k['id']], 4) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-header bg-white border-bottom-0 pt-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="font-weight-bold text-dark mb-1">2. Matriks Normalisasi \( (R) \)</h5>
                    <small class="text-muted">Proses menyamakan skala matematis menggunakan rumus Benefit/Cost.</small>
                </div>
                <div class="bg-light p-2 rounded text-muted small shadow-sm border" style="font-size: 0.8rem;">
                    <strong>Rumus Normalisasi:</strong><br>
                    Benefit: \( r_{ij} = \frac{x_{ij}}{\max(x_j)} \)<br>
                    Cost: \( r_{ij} = \frac{\min(x_j)}{x_{ij}} \)
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center table-math">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="align-middle">No</th>
                            <th width="20%" class="align-middle text-left">Nama Alternatif</th>
                            <?php foreach($hasil['kriteria'] as $k): ?>
                                <th class="align-middle">
                                    <span class="text-indigo font-weight-bold"><?= $k['kode_kriteria'] ?></span><br>
                                    <?php if($k['jenis'] == 'benefit'): ?>
                                        <small class="text-muted font-italic">r = x / MAX</small>
                                    <?php else: ?>
                                        <small class="text-muted font-italic">r = MIN / x</small>
                                    <?php endif; ?>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1; 
                        foreach($hasil['matriks_normalisasi'] as $berasId => $rowR): 
                            // Cari nilai terbesar di baris ini untuk di-highlight
                            $maxInRow = !empty($rowR) ? max($rowR) : 0;
                        ?>
                            <tr>
                                <td class="font-weight-bold"><?= $no++ ?></td>
                                <td class="text-left font-weight-bold text-dark"><?= esc($entitas[$berasId]['nama_beras']) ?></td>
                                <?php foreach($hasil['kriteria'] as $k): ?>
                                    <?php 
                                        $valR = $rowR[$k['id']];
                                        // Highlight biru muda jika merupakan nilai tertinggi di baris tersebut
                                        $highlight = ($valR == $maxInRow && $maxInRow > 0) ? 'background-color: #eff6ff; font-weight: bold; color: #1e40af;' : '';
                                    ?>
                                    <td style="<?= $highlight ?>"><?= number_format($valR, 4) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-5 shadow-sm" style="border: 1px solid #e2e8f0;">
        <div class="card-header bg-white border-bottom pt-4 pb-3 text-center">
            <h4 class="font-weight-bold text-dark mb-0">🏆 Hasil Akhir Perangkingan SAW</h4>
            <p class="text-muted small mt-1 mb-0">Diurutkan berdasarkan Nilai Preferensi \( (V_i = \sum w_j \times r_{ij}) \) dari terbesar ke terkecil.</p>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 1.05rem;">
                    <thead class="bg-light text-uppercase text-muted" style="font-size: 0.85rem; letter-spacing: 1px;">
                        <tr>
                            <th class="text-center py-3" width="10%">Ranking</th>
                            <th class="py-3" width="15%">Kode</th>
                            <th class="py-3" width="25%">Nama Alternatif (Beras)</th>
                            <th class="py-3" width="25%">Nilai Preferensi \( (V) \)</th>
                            <th class="text-center py-3" width="25%">Kategori / Label</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($hasil['ranking'] as $rank): ?>
                            <?php 
                                $berasData = $entitas[$rank['beras_id']]; 
                                $r = $rank['ranking'];
                                
                                // Tentukan styling row berdasarkan ranking
                                $rowClass = '';
                                if ($r == 1) $rowClass = 'rank-row-1';
                                elseif ($r == 2) $rowClass = 'rank-row-2';
                                elseif ($r == 3) $rowClass = 'rank-row-3';
                                
                                // Kalkulasi lebar dan warna progress bar preferensi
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
                                <td class="font-weight-bold"><span class="badge badge-indigo px-2 py-1"><?= esc($berasData['kode_beras']) ?></span></td>
                                <td class="font-weight-bold text-dark"><?= esc($berasData['nama_beras']) ?> <small class="text-muted d-block font-weight-normal"><?= esc($berasData['jenis_beras']) ?></small></td>
                                <td>
                                    <div class="font-weight-bold text-indigo" style="font-size: 1.2rem;"><?= number_format($prefValue, 4) ?></div>
                                    <div class="progress mt-1 bg-white shadow-sm" style="height:6px; border-radius:3px;">
                                        <div class="progress-bar <?= $barColor ?>" role="progressbar" style="width: <?= $pct ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <?= getBadgeNilaiLokal($prefValue) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-center border-top pt-4" style="gap: 15px;">
        <a href="<?= base_url('perhitungan') ?>" class="btn btn-outline-secondary px-4 shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-sync-alt mr-2"></i> Hitung Ulang Matriks
        </a>
        <a href="<?= base_url('beras') ?>" class="btn btn-indigo px-4 shadow-sm">
            <i class="fas fa-list-ul mr-2"></i> Kembali ke Data Beras
        </a>
    </div>

</div>
<?= $this->endSection() ?>