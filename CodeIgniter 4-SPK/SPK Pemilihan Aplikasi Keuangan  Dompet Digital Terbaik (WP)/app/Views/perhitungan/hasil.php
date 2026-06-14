<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<script>
MathJax = { tex: { inlineMath: [['\\(', '\\)'], ['$', '$']] } };
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .table th, .table td { vertical-align: middle; }
    
    /* Styling Ranking Spesial */
    .rank-1 { background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%); border-left: 5px solid #f59e0b; }
    .rank-2 { background: linear-gradient(90deg, #f8fafc 0%, #e2e8f0 100%); border-left: 5px solid #94a3b8; }
    .rank-3 { background: linear-gradient(90deg, #ffedd5 0%, #fed7aa 100%); border-left: 5px solid #b45309; }
</style>

<div class="container-fluid">
    
    <div class="card card-custom mb-4 bg-indigo">
        <div class="card-body py-4 text-center">
            <h4 class="font-weight-bold mb-3"><i class="fas fa-chart-line"></i> Laporan Analisis Weighted Product (WP)</h4>
            <div class="d-flex justify-content-center gap-3">
                <span class="badge badge-light text-dark px-3 py-2" style="border-radius: 8px;">Waktu: <?= $history['tanggal_hitung'] ?></span>
                <span class="badge badge-light text-dark px-3 py-2 mx-2" style="border-radius: 8px;">Alternatif: <?= $history['jumlah_alternatif'] ?></span>
                <span class="badge badge-light text-dark px-3 py-2" style="border-radius: 8px;">Kriteria: <?= $history['jumlah_kriteria'] ?></span>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-dark">Tahap 1: Matriks Keputusan Awal (X)</h5>
            <div class="mt-2 text-muted small">\( X_{ij} \) : Nilai alternatif ke-i pada kriteria ke-j</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped m-0 text-center">
                    <thead class="bg-light">
                        <tr>
                            <th rowspan="2" class="align-middle">Alternatif</th>
                            <?php foreach($kriteria as $k): ?>
                                <th><?= esc($k['kode_kriteria']) ?></th>
                            <?php endforeach; ?>
                        </tr>
                        <tr>
                            <?php foreach($kriteria as $k): ?>
                                <th class="font-weight-normal small">
                                    <span class="badge <?= strtolower($k['jenis']) == 'benefit' ? 'badge-success' : 'badge-warning' ?> d-block mb-1"><?= ucfirst($k['jenis']) ?></span>
                                </th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ecommerceList as $ec): ?>
                        <tr>
                            <td class="font-weight-bold text-left px-3"><?= esc($ec['kode_ecommerce']) ?> - <?= esc($ec['nama_ecommerce']) ?></td>
                            <?php foreach($kriteria as $k): ?>
                                <td><?= isset($matriksAwal[$ec['id']][$k['id']]) ? number_format($matriksAwal[$ec['id']][$k['id']], 4) : '0.0000' ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-dark">Tahap 2: Perbaikan Bobot (Wj)</h5>
            <div class="mt-2 text-muted small">\( W_j = \frac{w_j}{\sum w_j} \)</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered text-center m-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Kriteria</th>
                            <th>Bobot Awal (\( w_j \))</th>
                            <th>Bobot Diperbaiki (\( W_j \))</th>
                            <th>Pangkat Eksponen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($kriteria as $k): ?>
                        <tr>
                            <td class="font-weight-bold text-left px-3"><?= esc($k['kode_kriteria']) ?> - <?= esc($k['nama_kriteria']) ?></td>
                            <td><?= number_format($k['bobot'], 4) ?></td>
                            <td class="text-indigo font-weight-bold"><?= number_format($bobotDiperbaiki[$k['id']], 4) ?></td>
                            <td>
                                <?php if(strtolower($k['jenis']) == 'benefit'): ?>
                                    <span class="text-success font-weight-bold">+ <?= number_format($bobotDiperbaiki[$k['id']], 4) ?></span>
                                <?php else: ?>
                                    <span class="text-danger font-weight-bold">- <?= number_format($bobotDiperbaiki[$k['id']], 4) ?></span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-4">
        <div class="card-header bg-white py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-dark">Tahap 3: Perhitungan Vektor S (Si)</h5>
            <div class="mt-2 text-muted small">\( S_i = \prod_{j=1}^{n} X_{ij}^{W_j} \)</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center m-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-left px-3">Alternatif</th>
                            <th>Nilai Vektor S (\( S_i \))</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ecommerceList as $ec): ?>
                        <tr>
                            <td class="text-left px-3 font-weight-bold"><?= esc($ec['kode_ecommerce']) ?> - <?= esc($ec['nama_ecommerce']) ?></td>
                            <td class="text-dark font-weight-bold" style="font-size: 1.1rem;"><?= number_format($vektorS[$ec['id']], 4) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <tr class="bg-light border-top">
                            <td class="text-right font-weight-bold">Total (\( \sum S_i \))</td>
                            <td class="text-indigo font-weight-bold" style="font-size: 1.2rem;"><?= number_format($totalS, 4) ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-5 shadow" style="border: 1px solid #4f46e5;">
        <div class="card-header bg-white py-4 text-center">
            <h4 class="m-0 font-weight-bold" style="color: #4f46e5;">🏆 Hasil Akhir Perangkingan (WP)</h4>
            <div class="mt-2 text-muted small">Preferensi Relatif: \( V_i = \frac{S_i}{\sum S_i} \)</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead class="bg-light text-center">
                        <tr>
                            <th width="15%">RANKING</th>
                            <th width="15%">KODE</th>
                            <th width="40%" class="text-left">NAMA DOMPET DIGITAL</th>
                            <th width="30%">NILAI PREFERENSI (\( V_i \))</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($ranking as $r): ?>
                            <?php
                                $classRow = '';
                                $medal = '';
                                if ($r['ranking'] == 1) { $classRow = 'rank-1'; $medal = '🥇'; }
                                elseif ($r['ranking'] == 2) { $classRow = 'rank-2'; $medal = '🥈'; }
                                elseif ($r['ranking'] == 3) { $classRow = 'rank-3'; $medal = '🥉'; }
                            ?>
                        <tr class="<?= $classRow ?>">
                            <td class="text-center">
                                <?php if($r['ranking'] <= 3): ?>
                                    <span style="font-size: 1.8rem; vertical-align: middle;"><?= $medal ?></span>
                                    <span class="badge badge-warning text-dark ml-1" style="border-radius: 50%; font-size: 1rem; width: 28px; height: 28px; line-height: 20px;"><?= $r['ranking'] ?></span>
                                <?php else: ?>
                                    <span class="badge badge-secondary" style="border-radius: 50%; font-size: 1rem; width: 32px; height: 32px; line-height: 24px;"><?= $r['ranking'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center font-weight-bold text-muted"><?= esc($r['kode_ecommerce']) ?></td>
                            <td class="font-weight-bold text-dark" style="font-size: 1.1rem;"><?= esc($r['nama_ecommerce']) ?></td>
                            <td class="text-center">
                                <div class="font-weight-bold text-indigo mb-1" style="font-size: 1.3rem;">
                                    <?= number_format($r['nilai_preferensi'], 4) ?>
                                </div>
                                <div class="progress mx-auto" style="height: 6px; border-radius: 3px; max-width: 150px;">
                                    <div class="progress-bar <?= $r['nilai_preferensi'] >= 0.16 ? 'bg-success' : ($r['nilai_preferensi'] >= 0.14 ? 'bg-info' : 'bg-secondary') ?>" 
                                         style="width: <?= min($r['nilai_preferensi'] * 500, 100) ?>%"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white py-3 text-center border-top-0 mt-2">
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-outline-secondary font-weight-bold px-4 py-2" style="border-radius: 8px;"><i class="fas fa-redo-alt"></i> Hitung Ulang Baru</a>
        </div>
    </div>

</div>
<?= $this->endSection() ?>

