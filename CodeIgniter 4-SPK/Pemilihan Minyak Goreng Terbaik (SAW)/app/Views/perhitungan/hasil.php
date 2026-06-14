<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Helper lokal untuk render badge kategori
function renderBadgeKategori($nilai) {
    if ($nilai >= 0.8) return '<span class="badge badge-success px-2 py-1">Sangat Layak</span>';
    if ($nilai >= 0.6) return '<span class="badge badge-primary px-2 py-1">Layak</span>';
    if ($nilai >= 0.4) return '<span class="badge badge-warning px-2 py-1">Dipertimbangkan</span>';
    return '<span class="badge badge-secondary px-2 py-1">Tidak Layak</span>';
}

// Helper lokal untuk warna progress bar preferensi
function getBarColor($nilai) {
    if ($nilai >= 0.8) return 'bg-success';
    if ($nilai >= 0.6) return 'bg-primary';
    if ($nilai >= 0.4) return 'bg-warning';
    return 'bg-secondary';
}
?>

<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: 0; }
    
    /* Styling Spesial Rank 1, 2, 3 */
    .rank-1 { background: linear-gradient(to right, #fef3c7, #fde68a) !important; border-left: 4px solid #f59e0b !important; }
    .rank-2 { background: linear-gradient(to right, #f8fafc, #e2e8f0) !important; border-left: 4px solid #94a3b8 !important; }
    .rank-3 { background: linear-gradient(to right, #ffedd5, #fed7aa) !important; border-left: 4px solid #b45309 !important; }
    .rank-other { background-color: #ffffff !important; border-left: 4px solid transparent; }
</style>

<div class="container-fluid py-4">
    
    <div class="card card-custom shadow-sm mb-4 bg-indigo text-white">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="m-0 font-weight-bold">Laporan Perhitungan SAW</h5>
                <small class="opacity-75"><i class="far fa-clock mr-1"></i> <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></small>
            </div>
            <div class="text-right">
                <span class="badge bg-white text-indigo px-3 py-2 mr-2" style="border-radius: 8px;"><?= $history['jumlah_alternatif'] ?> Alternatif</span>
                <span class="badge bg-white text-indigo px-3 py-2" style="border-radius: 8px;"><?= $history['jumlah_kriteria'] ?> Kriteria</span>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-sm mb-5">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="m-0 font-weight-bold text-dark">1. Matriks Keputusan Awal $$X$$</h5>
            <small class="text-muted">Berisi nilai asli yang telah dikonversi menjadi standar desimal.</small>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0 text-center text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th class="align-middle text-left" rowspan="2" width="200">Alternatif</th>
                            <?php foreach ($kriteria as $k) : ?>
                                <th>
                                    <span class="badge badge-primary mb-1"><?= esc($k['kode_kriteria']) ?></span><br>
                                    <span class="font-weight-bold text-dark"><?= esc($k['nama_kriteria']) ?></span>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach ($kriteria as $k) : ?>
                                <td class="bg-white p-1">
                                    <small class="badge badge-<?= $k['jenis'] == 'benefit' ? 'success' : 'warning' ?> w-100" style="border-radius: 4px;">
                                        <?= esc($k['jenis']) ?> (<?= number_format($k['bobot'], 2) ?>)
                                    </small>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matriks_awal as $idAlt => $nilaiKriteria) : ?>
                            <tr>
                                <td class="text-left font-weight-bold text-dark">
                                    <span class="badge badge-light border mr-1"><?= esc($mapMinyak[$idAlt]['kode_minyak']) ?></span> 
                                    <?= esc($mapMinyak[$idAlt]['nama_minyak']) ?>
                                </td>
                                <?php foreach ($kriteria as $k) : ?>
                                    <td><?= number_format($nilaiKriteria[$k['id']], 4) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                        
                        <tr style="background-color: #d1fae5; color: #065f46; font-weight: bold;">
                            <td class="text-left">NILAI MAXIMAL (MAX)</td>
                            <?php foreach ($kriteria as $k) : ?>
                                <td><?= number_format($max_per_kriteria[$k['id']], 4) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr style="background-color: #fee2e2; color: #991b1b; font-weight: bold;">
                            <td class="text-left">NILAI MINIMAL (MIN)</td>
                            <?php foreach ($kriteria as $k) : ?>
                                <td><?= number_format($min_per_kriteria[$k['id']], 4) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-sm mb-5">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="m-0 font-weight-bold text-dark">2. Matriks Normalisasi $$R$$</h5>
            <div class="mt-2 text-center text-muted">
                <span class="mr-4"><strong>Benefit:</strong> $$ r_{ij} = \frac{x_{ij}}{\max(x_j)} $$</span>
                <span><strong>Cost:</strong> $$ r_{ij} = \frac{\min(x_j)}{x_{ij}} $$</span>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table table-bordered mb-0 text-center text-nowrap">
                    <thead class="bg-light">
                        <tr>
                            <th class="align-middle text-left" rowspan="2">Alternatif</th>
                            <?php foreach ($kriteria as $k) : ?>
                                <th><?= esc($k['kode_kriteria']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach ($kriteria as $k) : ?>
                                <td class="p-1">
                                    <?php if ($k['jenis'] == 'benefit') : ?>
                                        <small class="text-muted font-italic">r = x / MAX</small>
                                    <?php else : ?>
                                        <small class="text-muted font-italic">r = MIN / x</small>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($matriks_normalisasi as $idAlt => $nilaiKriteria) : ?>
                            <tr>
                                <td class="text-left font-weight-bold text-dark"><?= esc($mapMinyak[$idAlt]['nama_minyak']) ?></td>
                                <?php foreach ($kriteria as $k) : ?>
                                    <?php 
                                        $val = $nilaiKriteria[$k['id']];
                                        // Highlight sel bernilai 1.0000 (Max normalisasi)
                                        $isMax = abs($val - 1.0) < 0.0001; 
                                    ?>
                                    <td class="<?= $isMax ? 'font-weight-bold text-primary' : '' ?>" style="<?= $isMax ? 'background-color: #eff6ff;' : '' ?>">
                                        <?= number_format($val, 4) ?>
                                    </td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-lg mb-5" style="border: 1px solid #e2e8f0;">
        <div class="card-header bg-white py-4 border-0 text-center">
            <h4 class="m-0 font-weight-bold text-dark">🏆 Hasil Akhir Perangkingan SAW</h4>
            <p class="text-muted mt-1 mb-0">$$ V_i = \sum_{j=1}^{n} w_j r_{ij} $$</p>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 vertical-align-middle">
                <thead class="bg-light text-muted small">
                    <tr>
                        <th width="120" class="text-center font-weight-bold border-top-0 border-bottom-0 pb-3">RANKING</th>
                        <th class="border-top-0 border-bottom-0 pb-3 text-left">KODE</th>
                        <th class="border-top-0 border-bottom-0 pb-3 text-left">NAMA ALTERNATIF</th>
                        <th width="200" class="border-top-0 border-bottom-0 pb-3 text-left">NILAI PREFERENSI (V)</th>
                        <th width="180" class="border-top-0 border-bottom-0 pb-3 text-center">KATEGORI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rankingDB as $row) : ?>
                        <?php
                            $rankClass = 'rank-other';
                            if ($row['ranking'] == 1) $rankClass = 'rank-1';
                            elseif ($row['ranking'] == 2) $rankClass = 'rank-2';
                            elseif ($row['ranking'] == 3) $rankClass = 'rank-3';
                        ?>
                        <tr class="<?= $rankClass ?> border-bottom">
                            <td class="text-center align-middle">
                                <?php if ($row['ranking'] == 1) : ?>
                                    <span style="font-size:1.8rem;">🥇</span>
                                    <span class="badge badge-warning px-2 py-1 ml-1 shadow-sm text-dark" style="border-radius:50%;font-size:1rem;">1</span>
                                <?php elseif ($row['ranking'] == 2) : ?>
                                    <span style="font-size:1.8rem;">🥈</span>
                                    <span class="badge px-2 py-1 ml-1 shadow-sm text-dark" style="background-color:#cbd5e1; border-radius:50%;font-size:1rem;">2</span>
                                <?php elseif ($row['ranking'] == 3) : ?>
                                    <span style="font-size:1.8rem;">🥉</span>
                                    <span class="badge text-white px-2 py-1 ml-1 shadow-sm" style="background-color:#d97706; border-radius:50%;font-size:1rem;">3</span>
                                <?php else : ?>
                                    <span class="badge badge-light border px-3 py-2 text-muted" style="border-radius:8px; font-size:1rem;"><?= $row['ranking'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-light border px-2 py-1 font-weight-bold text-muted"><?= esc($row['kode_minyak']) ?></span>
                            </td>
                            <td class="align-middle font-weight-bold text-dark" style="font-size: 1.1rem;">
                                <?= esc($row['nama_minyak']) ?>
                            </td>
                            <td class="align-middle pr-4">
                                <div class="font-weight-bold text-indigo mb-1" style="font-size: 1.25rem;">
                                    <?= number_format($row['nilai_preferensi'], 4) ?>
                                </div>
                                <div class="progress bg-light" style="height: 6px; border-radius: 3px;">
                                    <div class="progress-bar <?= getBarColor($row['nilai_preferensi']) ?>" role="progressbar" style="width: <?= min($row['nilai_preferensi'] * 100, 100) ?>%"></div>
                                </div>
                            </td>
                            <td class="align-middle text-center">
                                <?= renderBadgeKategori($row['nilai_preferensi']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-center mt-5 mb-3">
        <a href="<?= base_url('minyak-goreng') ?>" class="btn btn-outline-secondary font-weight-bold px-4 py-2 mr-3" style="border-radius: 8px;">
            <i class="fas fa-list mr-2"></i> Data Alternatif
        </a>
        <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo font-weight-bold px-4 py-2 mr-3 shadow-sm">
            <i class="fas fa-sync-alt mr-2"></i> Hitung Ulang Matriks
        </a>
        <a href="#" class="btn btn-outline-info font-weight-bold px-4 py-2" style="border-radius: 8px;">
            <i class="fas fa-history mr-2"></i> Lihat History
        </a>
    </div>

</div>

<script>
    MathJax = { 
        tex: { 
            inlineMath: [['$', '$']]
        } 
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<?= $this->endSection() ?>