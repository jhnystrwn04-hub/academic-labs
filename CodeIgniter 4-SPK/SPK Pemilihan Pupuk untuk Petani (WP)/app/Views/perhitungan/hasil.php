<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-4">
    <div class="col-md-12">
        <div class="card border-0 shadow-sm bg-indigo text-white" style="border-radius: 12px;">
            <div class="card-body d-flex justify-content-between align-items-center py-3">
                <div>
                    <h5 class="font-weight-bold mb-0"><i class="fa fa-calendar-check mr-2"></i>Hasil Kalkulasi: <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></h5>
                    <small class="text-white-50">Log ID: #<?= $history['id'] ?> | Keterangan: <?= esc($history['keterangan']) ?></small>
                </div>
                <div class="text-right">
                    <span class="badge badge-light text-indigo p-2 mr-2" style="font-size: 0.9rem;">Alternatif: <?= $history['jumlah_alternatif'] ?></span>
                    <span class="badge badge-light text-indigo p-2" style="font-size: 0.9rem;">Kriteria: <?= $history['jumlah_kriteria'] ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="font-weight-bold text-indigo mb-2">1. Matriks Keputusan Awal ($X$)</h6>
        <p class="small text-muted mb-0">Tabel di bawah adalah konversi penilaian crisp sebelum diproses lebih lanjut.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover text-center table-sm">
                <thead class="bg-light">
                    <tr>
                        <th rowspan="2" class="align-middle">Alternatif (Pupuk)</th>
                        <?php foreach ($kriteria as $k): ?>
                            <th><?= esc($k['kode_kriteria']) ?></th>
                        <?php endforeach; ?>
                    </tr>
                    <tr>
                        <?php foreach ($kriteria as $k): ?>
                            <th class="small font-weight-normal text-muted">
                                <?= esc($k['nama_kriteria']) ?><br>
                                <span class="badge <?= $k['jenis'] == 'benefit' ? 'badge-success' : 'badge-warning' ?>"><?= $k['jenis'] ?></span>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pupuk as $p): ?>
                    <tr>
                        <td class="text-left font-weight-bold"><?= esc($p['kode_pupuk']) ?> - <?= esc($p['nama_pupuk']) ?></td>
                        <?php foreach ($kriteria as $k): 
                            $nilaiX = $matriks_awal[$p['id']][$k['id']] ?? 0;
                        ?>
                            <td><?= number_format($nilaiX, 4) ?></td>
                        <?php endforeach; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="font-weight-bold text-indigo mb-1">2. Pangkat Kriteria ($W_j$) & Perhitungan Vektor S ($S_i$)</h6>
        <div class="mb-3 text-center" style="font-size: 1.1rem;">
            $$ S_i = \prod_{j=1}^{n} X_{ij}^{W_j} $$
        </div>
        <p class="small text-muted mb-0">Pangkat positif untuk kriteria Benefit, dan pangkat negatif untuk Cost.</p>
    </div>
    <div class="card-body">
        
        <div class="table-responsive mb-4">
            <table class="table table-bordered table-sm text-center">
                <thead class="bg-light">
                    <tr>
                        <th>Pangkat Bobot Ternormalisasi ($W_j$)</th>
                        <?php foreach ($kriteria as $k): ?>
                            <th class="<?= $kriteria_normalisasi[$k['id']] < 0 ? 'text-danger' : 'text-success' ?> font-weight-bold">
                                <?= number_format($kriteria_normalisasi[$k['id']], 4) ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
            </table>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover text-center table-sm">
                <thead class="bg-indigo text-white">
                    <tr>
                        <th class="text-left">Alternatif</th>
                        <th>Nilai Vektor S ($S_i$)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pupuk as $p): ?>
                    <tr>
                        <td class="text-left font-weight-bold"><?= esc($p['kode_pupuk']) ?> - <?= esc($p['nama_pupuk']) ?></td>
                        <td class="font-weight-bold text-dark" style="background-color: #eff6ff;"><?= number_format($vektor_s[$p['id']], 6) ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr class="bg-light">
                        <td class="text-right font-weight-bold text-danger">TOTAL SUM ($ \sum S_i $)</td>
                        <td class="font-weight-bold text-danger"><?= number_format($total_s, 6) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h6 class="font-weight-bold text-indigo mb-1">3. Perhitungan Nilai Preferensi ($V_i$)</h6>
        <div class="mb-3 text-center" style="font-size: 1.1rem;">
            $$ V_i = \frac{S_i}{\sum_{i=1}^{n} S_i} $$
        </div>
        <p class="small text-muted mb-0">Nilai preferensi dihitung dengan membagi Nilai Vektor $S$ masing-masing alternatif dengan Total Sum $S$.</p>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered table-hover text-center table-sm">
                <thead class="bg-indigo text-white">
                    <tr>
                        <th class="text-left">Alternatif</th>
                        <th>Nilai Vektor $S_i$</th>
                        <th>Total Sum $\sum S_i$</th>
                        <th>Proses Perhitungan</th>
                        <th>Nilai Preferensi ($V_i$)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pupuk as $p): 
                        $s_i = $vektor_s[$p['id']];
                        $v_i = $s_i / $total_s;
                    ?>
                    <tr>
                        <td class="text-left font-weight-bold"><?= esc($p['kode_pupuk']) ?> - <?= esc($p['nama_pupuk']) ?></td>
                        <td><?= number_format($s_i, 6) ?></td>
                        <td><?= number_format($total_s, 6) ?></td>
                        <td class="text-muted" style="font-size: 0.9rem;"><span class="badge badge-light border px-2 py-1"><?= number_format($s_i, 6) ?> &divide; <?= number_format($total_s, 6) ?></span></td>
                        <td class="font-weight-bold text-indigo" style="background-color: #eff6ff;"><?= number_format($v_i, 6) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
    <div class="card-header border-0 pt-4 pb-3" style="background-color: #f8fafc;">
        <h4 class="font-weight-bold text-indigo mb-1 text-center">🏆 4. Hasil Akhir Perangkingan</h4>
        <div class="mb-2 text-center" style="font-size: 1.1rem;">
            Berdasarkan nilai preferensi ($V_i$) tertinggi
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 text-center align-middle" style="font-size: 1.05rem;">
                <thead class="bg-indigo text-white">
                    <tr>
                        <th class="py-3">RANKING</th>
                        <th class="py-3">KODE</th>
                        <th class="py-3 text-left">NAMA PUPUK</th>
                        <th class="py-3">NILAI PREFERENSI ($V_i$)</th>
                        <th class="py-3">KATEGORI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $r): 
                        $rank = $r['ranking'];
                        $bgClass = ''; $borderLeft = ''; $badgeMedal = '';
                        
                        if ($rank == 1) {
                            $bgClass = 'background: linear-gradient(to right, #dcfce7, #bbf7d0);';
                            $borderLeft = 'border-left: 5px solid #22c55e;';
                            $badgeMedal = '<span style="font-size:1.8rem;">🥇</span> <span class="badge badge-success px-2 py-1 ml-1 shadow-sm" style="border-radius:50%;font-size:1rem;">1</span>';
                        } elseif ($rank == 2) {
                            $bgClass = 'background: linear-gradient(to right, #f8fafc, #e2e8f0);';
                            $borderLeft = 'border-left: 5px solid #94a3b8;';
                            $badgeMedal = '<span style="font-size:1.8rem;">🥈</span> <span class="badge badge-secondary px-2 py-1 ml-1 shadow-sm" style="border-radius:50%;font-size:1rem;">2</span>';
                        } elseif ($rank == 3) {
                            $bgClass = 'background: linear-gradient(to right, #ffedd5, #fed7aa);';
                            $borderLeft = 'border-left: 5px solid #b45309;';
                            $badgeMedal = '<span style="font-size:1.8rem;">🥉</span> <span class="badge px-2 py-1 ml-1 shadow-sm text-white" style="background-color:#b45309; border-radius:50%;font-size:1rem;">3</span>';
                        } else {
                            $bgClass = 'background: #ffffff;';
                            $borderLeft = 'border-left: 5px solid #e2e8f0;';
                            $badgeMedal = '<span class="badge badge-light border px-2 py-1 shadow-sm" style="border-radius:50%;font-size:1rem;">'.$rank.'</span>';
                        }

                        $valV = (float)$r['nilai_preferensi'];
                        $pctV = min($valV * 100 * 2, 100); // Visual scalar multiplier untuk visual progress
                        $barColor = $valV > 0.13 ? 'bg-success' : ($valV > 0.10 ? 'bg-primary' : ($valV > 0.08 ? 'bg-warning' : 'bg-secondary'));
                        $catBadge = $valV > 0.13 ? '<span class="badge badge-success">Sangat Direkomendasikan</span>' : ($valV > 0.10 ? '<span class="badge badge-primary">Direkomendasikan</span>' : '<span class="badge badge-secondary">Biasa</span>');
                    ?>
                    <tr style="<?= $bgClass ?> <?= $borderLeft ?>">
                        <td class="align-middle"><?= $badgeMedal ?></td>
                        <td class="align-middle font-weight-bold text-muted"><?= esc($r['kode_pupuk']) ?></td>
                        <td class="align-middle text-left font-weight-bold text-dark" style="font-size: 1.1rem;"><?= esc($r['nama_pupuk']) ?></td>
                        <td class="align-middle" style="width: 25%;">
                            <div class="font-weight-bold text-indigo mb-1" style="font-size: 1.2rem;"><?= number_format($valV, 4) ?></div>
                            <div class="progress mx-auto" style="height: 6px; border-radius: 3px; max-width: 80%;">
                                <div class="progress-bar <?= $barColor ?>" style="width: <?= $pctV ?>%"></div>
                            </div>
                        </td>
                        <td class="align-middle"><?= $catBadge ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="text-center mt-5 mb-5">
    <a href="<?= base_url('perhitungan') ?>" class="btn btn-outline-secondary px-4 py-2 font-weight-bold shadow-sm mx-2" style="border-radius: 8px;">
        <i class="fa fa-undo mr-1"></i> Hitung Ulang
    </a>
    <a href="<?= base_url('history') ?>" class="btn btn-outline-info px-4 py-2 font-weight-bold shadow-sm mx-2" style="border-radius: 8px;">
        <i class="fa fa-history mr-1"></i> Lihat History
    </a>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    MathJax = {
        tex: {
            inlineMath: [['$', '$'], ['\\(', '\\)']]
        }
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>
<?= $this->endSection() ?>