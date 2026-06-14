<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .card { border-radius: 12px; border: none; }
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .btn { border-radius: 8px; }
    .table-responsive { border-radius: 8px; overflow: hidden; }
    .rank-1 { background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b !important; }
    .rank-2 { background: linear-gradient(90deg, #f8fafc 0%, #e2e8f0 100%); border-left: 4px solid #94a3b8 !important; }
    .rank-3 { background: linear-gradient(90deg, #ffedd5 0%, #fed7aa 100%); border-left: 4px solid #b45309 !important; }
</style>

<script>
    MathJax = { tex: { inlineMath: [['\\(', '\\)'], ['$', '$']] } };
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<?php
// Helper lokal untuk menentukan badge kategori berdasarkan nilai MOORA
function getBadgeKategori($nilai) {
    if ($nilai > 0.05) { return '<span class="badge badge-success px-3 py-1">Sangat Direkomendasikan</span>'; }
    if ($nilai > 0.02) { return '<span class="badge badge-info px-3 py-1">Direkomendasikan</span>'; }
    if ($nilai > 0)    { return '<span class="badge badge-warning px-3 py-1">Dipertimbangkan</span>'; }
    return '<span class="badge badge-secondary px-3 py-1">Kurang Sesuai</span>';
}
function getColorBar($nilai) {
    if ($nilai > 0.05) return 'bg-success';
    if ($nilai > 0.02) return 'bg-info';
    if ($nilai > 0)    return 'bg-warning';
    return 'bg-secondary';
}
?>

<div class="container-fluid py-4">
    
    <div class="card shadow-sm mb-4 border-left-indigo" style="border-left: 4px solid #4f46e5;">
        <div class="card-body py-3">
            <div class="row align-items-center">
                <div class="col-md-4 mb-2 mb-md-0 border-right">
                    <small class="text-muted d-block font-weight-bold text-uppercase">Tanggal Perhitungan</small>
                    <span class="font-weight-bold text-dark" style="font-size: 1.1rem;"><?= date('d M Y - H:i', strtotime($history['tanggal_hitung'])) ?></span>
                </div>
                <div class="col-md-4 mb-2 mb-md-0 border-right">
                    <small class="text-muted d-block font-weight-bold text-uppercase">Jumlah Alternatif</small>
                    <span class="font-weight-bold text-dark" style="font-size: 1.1rem;"><?= $history['jumlah_alternatif'] ?> Toko Sembako</span>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block font-weight-bold text-uppercase">Jumlah Kriteria</small>
                    <span class="font-weight-bold text-dark" style="font-size: 1.1rem;"><?= $history['jumlah_kriteria'] ?> Kriteria</span>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-5" style="border: 1px solid #e0e7ff;">
        <div class="card-header bg-white py-4 border-bottom-0 text-center">
            <h4 class="m-0 font-weight-bold text-indigo">🏆 Hasil Akhir Perangkingan MOORA</h4>
            <p class="text-muted m-0 mt-1">Daftar toko sembako diurutkan berdasarkan Nilai Optimasi (Yi) tertinggi.</p>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive m-0">
                <table class="table table-hover m-0">
                    <thead class="bg-indigo text-white">
                        <tr>
                            <th class="text-center" width="15%" style="font-size: 1.1rem;">Peringkat</th>
                            <th width="15%" style="font-size: 1.1rem;">Kode</th>
                            <th width="30%" style="font-size: 1.1rem;">Nama Toko Sembako</th>
                            <th width="20%" style="font-size: 1.1rem;">Nilai Preferensi (Yi)</th>
                            <th class="text-center" width="20%" style="font-size: 1.1rem;">Kategori</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ranking as $idx => $r): ?>
                            <?php 
                                $rowClass = '';
                                $rankHtml = '';
                                if ($r['ranking'] == 1) {
                                    $rowClass = 'rank-1';
                                    $rankHtml = '<span style="font-size:1.8rem;">🥇</span> <span class="badge badge-warning px-2 py-1 ml-1 text-dark" style="border-radius:50%;font-size:1rem;">1</span>';
                                } elseif ($r['ranking'] == 2) {
                                    $rowClass = 'rank-2';
                                    $rankHtml = '<span style="font-size:1.8rem;">🥈</span> <span class="badge badge-secondary px-2 py-1 ml-1" style="border-radius:50%;font-size:1rem;">2</span>';
                                } elseif ($r['ranking'] == 3) {
                                    $rowClass = 'rank-3';
                                    $rankHtml = '<span style="font-size:1.8rem;">🥉</span> <span class="badge px-2 py-1 ml-1 text-white" style="background-color:#d97706; border-radius:50%;font-size:1rem;">3</span>';
                                } else {
                                    $rankHtml = '<span class="badge badge-light border text-muted px-3 py-2" style="border-radius:8px;font-size:1.1rem;">'.$r['ranking'].'</span>';
                                }
                                
                                // Kalkulasi lebar progress bar statis (untuk tampilan saja karena Yi bisa negatif)
                                $valNormal = ($r['nilai_preferensi'] + 0.5) * 100; // Asumsi shift range ke positif untuk bar
                                $barWidth = max(min($valNormal, 100), 0);
                            ?>
                            <tr class="<?= $rowClass ?>">
                                <td class="text-center align-middle"><?= $rankHtml ?></td>
                                <td class="align-middle"><span class="badge badge-dark"><?= esc($r['kode_toko']) ?></span></td>
                                <td class="align-middle font-weight-bold" style="font-size: 1.1rem;"><?= esc($r['nama_toko']) ?></td>
                                <td class="align-middle">
                                    <div class="font-weight-bold text-indigo mb-1" style="font-size: 1.3rem;">
                                        <?= number_format($r['nilai_preferensi'], 4) ?>
                                    </div>
                                    <div class="progress bg-light" style="height: 6px; border-radius: 3px;">
                                        <div class="progress-bar <?= getColorBar($r['nilai_preferensi']) ?>" style="width: <?= $barWidth ?>%"></div>
                                    </div>
                                </td>
                                <td class="text-center align-middle">
                                    <?= getBadgeKategori($r['nilai_preferensi']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3 border-top d-flex justify-content-center">
            <a href="<?= base_url('toko_sembako') ?>" class="btn btn-outline-secondary shadow-sm mr-2 font-weight-bold"><i class="fas fa-arrow-left"></i> Kembali ke Data</a>
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo shadow-sm font-weight-bold px-4"><i class="fas fa-sync-alt"></i> Hitung Ulang Matriks</a>
        </div>
    </div>

    <h5 class="font-weight-bold text-muted mb-3 border-bottom pb-2">Rincian Perhitungan Matematis</h5>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-table"></i> Matriks Keputusan Awal (X)</h6>
            <div class="text-right">
                <span class="badge badge-light border text-muted">\( X_{ij} \)</span>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive shadow-sm">
                <table class="table table-bordered table-striped m-0 text-sm">
                    <thead class="bg-indigo text-white text-center">
                        <tr>
                            <th rowspan="2" class="align-middle" width="20%">Alternatif / Kriteria</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th><?= esc($k['kode_kriteria']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach ($kriteria as $k): ?>
                                <th class="font-weight-normal pb-2" style="font-size: 0.8rem;">
                                    <?= esc($k['nama_kriteria']) ?><br>
                                    <span class="badge <?= ($k['jenis'] == 'benefit') ? 'badge-success' : 'badge-warning' ?> mt-1"><?= ucfirst(esc($k['jenis'])) ?></span>
                                    <br><small>W: <?= (float)$k['bobot'] ?></small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($entitas_data as $t_id => $toko): ?>
                            <tr>
                                <td class="text-left font-weight-bold bg-light"><?= esc($toko['nama_toko']) ?></td>
                                <?php foreach ($kriteria as $k): ?>
                                    <td><?= isset($matriks_awal[$t_id][$k['id']]) ? number_format($matriks_awal[$t_id][$k['id']], 4) : '0.0000' ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                        
                        <tr style="background-color: #d1fae5; color: #065f46; font-weight: bold;">
                            <td class="text-right">MAX (Nilai Tertinggi)</td>
                            <?php foreach ($kriteria as $k): ?>
                                <td><?= number_format($max_per_kriteria[$k['id']], 4) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr style="background-color: #fee2e2; color: #991b1b; font-weight: bold;">
                            <td class="text-right">MIN (Nilai Terendah)</td>
                            <?php foreach ($kriteria as $k): ?>
                                <td><?= number_format($min_per_kriteria[$k['id']], 4) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <tr class="bg-dark text-white font-weight-bold">
                            <td class="text-right">Akar Sum Kuadrat (\( \sqrt{\sum x^2} \))</td>
                            <?php foreach ($kriteria as $k): ?>
                                <td><?= number_format($akar_sum_kuadrat[$k['id']], 4) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-divide"></i> Matriks Normalisasi (X*)</h6>
                <div class="text-right">
                    <span class="badge badge-light border text-muted">\( X^*_{ij} = \frac{x_{ij}}{\sqrt{\sum x_{ij}^2}} \)</span>
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive shadow-sm">
                <table class="table table-bordered m-0 text-sm">
                    <thead class="bg-indigo text-white text-center">
                        <tr>
                            <th class="align-middle">Alternatif \ Kriteria</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th>
                                    <?= esc($k['kode_kriteria']) ?><br>
                                    <small class="text-light font-italic">\( x / \sqrt{\sum x^2} \)</small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($entitas_data as $t_id => $toko): ?>
                            <tr>
                                <td class="text-left font-weight-bold bg-light"><?= esc($toko['nama_toko']) ?></td>
                                <?php foreach ($kriteria as $k): ?>
                                    <?php 
                                        $val = isset($matriks_normalisasi[$t_id][$k['id']]) ? $matriks_normalisasi[$t_id][$k['id']] : 0;
                                        // Cari nilai max di baris ini untuk highlight
                                        $maxBaris = max($matriks_normalisasi[$t_id]);
                                        $bgClass = ($val == $maxBaris) ? 'background-color: #eff6ff; font-weight: bold; color: #1d4ed8;' : '';
                                    ?>
                                    <td style="<?= $bgClass ?>"><?= number_format($val, 4) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-balance-scale"></i> Matriks Normalisasi Terbobot (W * X*)</h6>
                <div class="text-right">
                    <span class="badge badge-light border text-muted">\( W_j \cdot X^*_{ij} \)</span>
                </div>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive shadow-sm">
                <table class="table table-bordered m-0 text-sm">
                    <thead class="bg-indigo text-white text-center">
                        <tr>
                            <th class="align-middle">Alternatif \ Kriteria</th>
                            <?php foreach ($kriteria as $k): ?>
                                <th>
                                    <?= esc($k['kode_kriteria']) ?><br>
                                    <small class="text-light font-italic">\( w \cdot x^* \)</small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        <?php foreach ($entitas_data as $t_id => $toko): ?>
                            <tr>
                                <td class="text-left font-weight-bold bg-light"><?= esc($toko['nama_toko']) ?></td>
                                <?php foreach ($kriteria as $k): ?>
                                    <?php 
                                        $val = isset($matriks_terbobot[$t_id][$k['id']]) ? $matriks_terbobot[$t_id][$k['id']] : 0;
                                    ?>
                                    <td><?= number_format($val, 4) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-subscript"></i> Nilai Optimasi (Yi)</h6>
            <div class="text-right">
                <span class="badge badge-light border text-muted">\( y_i = \sum(w \cdot X^*_{benefit}) - \sum(w \cdot X^*_{cost}) \)</span>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive shadow-sm" style="max-width: 800px; margin: 0 auto;">
                <table class="table table-bordered table-striped m-0 text-sm">
                    <thead class="bg-indigo text-white text-center">
                        <tr>
                            <th width="40%">Nama Alternatif</th>
                            <th width="20%">Σ Benefit (Max)</th>
                            <th width="20%">Σ Cost (Min)</th>
                            <th width="20%" class="bg-dark">Nilai Yi (Pref)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entitas_data as $t_id => $toko): ?>
                            <tr>
                                <td class="font-weight-bold"><?= esc($toko['nama_toko']) ?></td>
                                <td class="text-center text-success font-weight-bold"><?= number_format($nilai_yi_detail[$t_id]['sum_benefit'], 4) ?></td>
                                <td class="text-center text-danger font-weight-bold"><?= number_format($nilai_yi_detail[$t_id]['sum_cost'], 4) ?></td>
                                <td class="text-center bg-light text-indigo font-weight-bold" style="font-size: 1.1rem;"><?= number_format($nilai_yi_detail[$t_id]['yi'], 4) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>
