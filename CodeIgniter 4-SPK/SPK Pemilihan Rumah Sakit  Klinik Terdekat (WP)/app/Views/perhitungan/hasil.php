<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-primer { background-color: #0ba360; color: white; border: none; }
    .btn-primer:hover { background-color: #09874f; color: white; }
    .text-primer { color: #0ba360; }
    .badge-primer { background-color: #0ba360; color: white; }
    .table-math th, .table-math td { vertical-align: middle; }
    
    /* Styling Gradient untuk Ranking */
    .rank-row-1 { background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b !important; }
    .rank-row-2 { background: linear-gradient(90deg, #f8fafc 0%, #e2e8f0 100%); border-left: 4px solid #94a3b8 !important; }
    .rank-row-3 { background: linear-gradient(90deg, #ffedd5 0%, #fed7aa 100%); border-left: 4px solid #b45309 !important; }
</style>

<script>
    MathJax = { tex: { inlineMath: [['\\(', '\\)'], ['$', '$']] } };
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="font-weight-bold text-dark mb-0">Laporan Detail Perhitungan WP</h3>
        <div>
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-outline-secondary shadow-sm mr-2" style="border-radius: 8px;"><i class="fas fa-undo mr-1"></i> Hitung Ulang</a>
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-primer shadow-sm" style="border-radius: 8px;"><i class="fas fa-trophy mr-1"></i> Lihat Halaman Ranking</a>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted text-uppercase font-weight-bold">Waktu Eksekusi</small>
                    <h5 class="mb-0 mt-1 font-weight-bold"><?= date('d M Y, H:i') ?></h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted text-uppercase font-weight-bold">Jumlah Alternatif</small>
                    <h5 class="mb-0 mt-1 font-weight-bold"><?= count($faskes) ?> Fasilitas Kesehatan</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm" style="border-radius: 12px;">
                <div class="card-body">
                    <small class="text-muted text-uppercase font-weight-bold">Jumlah Kriteria</small>
                    <h5 class="mb-0 mt-1 font-weight-bold"><?= count($kriteria) ?> Kriteria Penilaian</h5>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
            <h5 class="font-weight-bold text-dark mb-1">1. Matriks Keputusan Awal (X)</h5>
            <small class="text-muted">Nilai rating kinerja setelah konversi untuk setiap alternatif pada setiap kriteria.</small>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-math text-center">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="2" class="align-middle">Alternatif / Entitas</th>
                            <?php foreach($kriteria as $k): ?>
                                <th>
                                    <span class="badge badge-primer"><?= esc($k['kode_kriteria']) ?></span><br>
                                    <small><?= esc($k['nama_kriteria']) ?></small>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach($kriteria as $k): ?>
                                <th class="text-muted" style="font-size: 12px; font-weight: normal;">
                                    Bobot: <?= number_format($k['bobot'], 4) ?><br>
                                    <span class="badge <?= $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= ucfirst($k['jenis']) ?></span>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($faskes as $fid => $f): ?>
                            <tr>
                                <td class="text-left font-weight-bold pl-3"><?= esc($f['nama_faskes']) ?></td>
                                <?php foreach($kriteria as $k): ?>
                                    <?php $nilai = isset($matriks_awal[$fid][$k['id']]) ? floatval($matriks_awal[$fid][$k['id']]) : 0; ?>
                                    <td><?= number_format($nilai, 4) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
            <h5 class="font-weight-bold text-dark mb-1">2. Perhitungan Vektor S</h5>
            <div class="mt-2 text-center text-primer mb-2" style="font-size: 1.1rem; overflow-x: auto;">
                \( S_i = \prod_{j=1}^{n} (X_{ij})^{W_j} \)
            </div>
            <small class="text-muted">Setiap kriteria dipangkatkan dengan bobot hasil normalisasi (pangkat positif untuk Benefit, negatif untuk Cost), lalu dikalikan.</small>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-math text-center">
                    <thead class="bg-light">
                        <tr>
                            <th class="align-middle">Alternatif / Entitas</th>
                            <th class="align-middle bg-primer text-white">Nilai Vektor S ($S_i$)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $totalSemuaS = 0; ?>
                        <?php foreach($vektor_s as $fid => $nilaiS): ?>
                            <?php $totalSemuaS += $nilaiS; ?>
                            <tr>
                                <td class="text-left font-weight-bold pl-3"><?= esc($faskes[$fid]['nama_faskes']) ?></td>
                                <td class="font-weight-bold text-primer" style="font-size: 16px;"><?= number_format($nilaiS, 6) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <tr style="background-color: #e0e7ff;">
                            <td class="text-right font-weight-bold text-primer">Total \(\Sigma S\)</td>
                            <td class="font-weight-bold text-primer" style="font-size: 18px;"><?= number_format($totalSemuaS, 6) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
            <h5 class="font-weight-bold text-dark mb-1">3. Perhitungan Nilai Preferensi (Vektor V)</h5>
            <div class="mt-2 text-center text-primer mb-2" style="font-size: 1.1rem; overflow-x: auto;">
                \( V_i = \frac{S_i}{\sum S} \)
            </div>
            <small class="text-muted">Membagi nilai Vektor S dari setiap alternatif dengan total dari seluruh nilai Vektor S.</small>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-math text-center">
                    <thead class="bg-light">
                        <tr>
                            <th class="align-middle">Alternatif / Entitas</th>
                            <th class="align-middle">Nilai $S_i$</th>
                            <th class="align-middle">Proses Perhitungan</th>
                            <th class="align-middle bg-primer text-white">Nilai Preferensi ($V_i$)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($vektor_v as $fid => $nilaiV): ?>
                            <tr>
                                <td class="text-left font-weight-bold pl-3"><?= esc($faskes[$fid]['nama_faskes']) ?></td>
                                <td><?= number_format($vektor_s[$fid], 6) ?></td>
                                <td class="text-muted text-nowrap" style="font-size: 14px;">
                                    \( \frac{<?= number_format($vektor_s[$fid], 6) ?>}{<?= number_format($totalSemuaS, 6) ?>} \)
                                </td>
                                <td class="font-weight-bold text-primer" style="font-size: 16px;">
                                    <?= number_format($nilaiV, 6) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; border: 1px solid #e5e7eb;">
        <div class="card-header bg-white border-bottom pt-4 pb-3 text-center">
            <h4 class="font-weight-bold text-dark mb-1">🏆 4. Hasil Akhir Perangkingan Weighted Product</h4>
            <div class="mt-2 text-center text-primer mb-2" style="font-size: 1.1rem;">
                \( V_i = \frac{S_i}{\sum S} \)
            </div>
            <small class="text-muted">Nilai Preferensi Vektor V (yang terbesar adalah yang terbaik).</small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 table-hover align-middle">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th width="15%" class="text-center py-3">RANKING</th>
                            <th width="15%" class="py-3">KODE</th>
                            <th width="40%" class="py-3">NAMA FASILITAS KESEHATAN</th>
                            <th width="30%" class="py-3">NILAI PREFERENSI (V)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ranking as $rank): ?>
                            <?php 
                                $r = $rank['ranking'];
                                $rowClass = ($r == 1) ? 'rank-row-1' : (($r == 2) ? 'rank-row-2' : (($r == 3) ? 'rank-row-3' : ''));
                                
                                // Kalkulasi lebar bar persentase visual (relatif terhadap nilai rank 1)
                                $maxV = $ranking[0]['nilai_preferensi'];
                                $barWidth = $maxV > 0 ? ($rank['nilai_preferensi'] / $maxV * 100) : 0;
                                
                                // Penentuan warna threshold
                                $val = $rank['nilai_preferensi'];
                                $barColor = ($val > 0.3) ? 'bg-success' : (($val > 0.15) ? 'bg-info' : (($val > 0.05) ? 'bg-warning' : 'bg-secondary'));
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
                                <td><span class="badge bg-white border shadow-sm px-2 py-1 text-dark"><?= esc($faskes[$rank['faskes_id']]['kode_faskes']) ?></span></td>
                                <td class="font-weight-bold" style="font-size: 1.1rem;"><?= esc($faskes[$rank['faskes_id']]['nama_faskes']) ?></td>
                                <td class="py-3 pr-4">
                                    <div class="font-weight-bold text-primer mb-1" style="font-size: 1.2rem;"><?= number_format($rank['nilai_preferensi'], 6) ?></div>
                                    <div class="progress shadow-sm" style="height: 8px; border-radius: 4px; background-color: rgba(0,0,0,0.05);">
                                        <div class="progress-bar <?= $barColor ?>" style="width: <?= $barWidth ?>%"></div>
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
<?= $this->endSection() ?>