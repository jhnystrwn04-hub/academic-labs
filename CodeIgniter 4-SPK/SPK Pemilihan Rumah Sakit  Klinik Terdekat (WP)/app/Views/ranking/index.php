<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<?php
// Helper lokal untuk kategori badge brand & nilai (sesuai best practice CI4 view logic ringan)
function getBadgeBpjs($status) {
    if ($status === 'Menerima BPJS') return '<span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Menerima BPJS</span>';
    return '<span class="badge badge-danger px-2 py-1"><i class="fas fa-times-circle mr-1"></i> Tidak Menerima BPJS</span>';
}

function getBadgeNilai($nilai) {
    if ($nilai >= 0.20) return '<span class="badge badge-success px-2 py-1 w-100 mt-2">Sangat Direkomendasikan</span>';
    if ($nilai >= 0.10) return '<span class="badge badge-info px-2 py-1 w-100 mt-2">Direkomendasikan</span>';
    if ($nilai >= 0.05) return '<span class="badge badge-warning px-2 py-1 w-100 mt-2 text-dark">Cukup Direkomendasikan</span>';
    return '<span class="badge badge-secondary px-2 py-1 w-100 mt-2">Kurang Direkomendasikan</span>';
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
    .btn-outline-primer { border: 1px solid #0ba360; color: #0ba360; }
    .btn-outline-primer:hover { background-color: #0ba360; color: white; }
    .text-primer { color: #0ba360; }
    
    /* Gradient Ranking Backgrounds */
    .rank-bg-1 { background: linear-gradient(135deg, #fef3c7, #fde68a); }
    .rank-bg-2 { background: linear-gradient(135deg, #f8fafc, #e2e8f0); }
    .rank-bg-3 { background: linear-gradient(135deg, #ffedd5, #fed7aa); }
    .rank-bg-other { background: #f1f5f9; }
    
    /* Gradient Badges */
    .badge-grad-green { background: linear-gradient(90deg, #10b981, #059669); color: white; }
    .badge-grad-blue { background: linear-gradient(90deg, #3b82f6, #2563eb); color: white; }
    .badge-grad-cyan { background: linear-gradient(90deg, #06b6d4, #0891b2); color: white; }
    .badge-grad-lime { background: linear-gradient(90deg, #84cc16, #65a30d); color: white; }

    .card-ranking { transition: transform 0.2s, box-shadow 0.2s; }
    .card-ranking:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important; }
</style>

<div class="container-fluid py-4">
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm border-0" style="border-radius: 8px;">
            <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm border-0" style="border-radius: 8px;">
            <i class="fas fa-exclamation-triangle mr-2"></i><?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="font-weight-bold text-dark mb-1">Rekomendasi Terbaik</h3>
            <?php if ($history): ?>
                <span class="text-muted"><i class="fas fa-clock mr-1"></i> Diperbarui: <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></span>
                <span class="text-muted ml-3"><i class="fas fa-database mr-1"></i> <?= $history['jumlah_alternatif'] ?> Alternatif Dievaluasi</span>
            <?php endif; ?>
        </div>
        <div>
            <?php if ($history): ?>
                <a href="<?= base_url('ranking/export-pdf') ?>" class="btn btn-outline-danger shadow-sm mr-2" style="border-radius: 8px;" onclick="window.print(); return false;">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                </a>
                <a href="<?= base_url('ranking/export-excel') ?>" class="btn btn-outline-success shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </a>
            <?php else: ?>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-primer shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-rocket mr-1"></i> Jalankan Perhitungan Baru
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
            <button class="btn btn-light btn-block text-left font-weight-bold shadow-sm d-flex justify-content-between align-items-center" type="button" data-toggle="collapse" data-target="#collapseFilter" style="border-radius: 8px;">
                <span><i class="fas fa-filter text-primer mr-2"></i> Filter & Urutkan Hasil</span>
                <i class="fas fa-chevron-down"></i>
            </button>
        </div>
        <div class="collapse <?= (isset($_GET['status_bpjs']) || isset($_GET['q'])) ? 'show' : '' ?>" id="collapseFilter">
            <div class="card-body pt-3 pb-4">
                <form action="<?= base_url('ranking') ?>" method="GET">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="text-muted font-weight-bold"><small>Cari Faskes</small></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                                </div>
                                <input type="text" name="q" class="form-control bg-light border-0" placeholder="Nama atau kode..." value="<?= esc($_GET['q'] ?? '') ?>" style="border-radius: 0 8px 8px 0;">
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted font-weight-bold"><small>Layanan Kesehatan</small></label>
                            <div class="bg-light p-2" style="border-radius: 8px;">
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" class="custom-control-input" id="bpjsYes" name="status_bpjs[]" value="Menerima BPJS" <?= (empty($_GET['status_bpjs']) || in_array('Menerima BPJS', $_GET['status_bpjs'])) ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="bpjsYes">Menerima BPJS</label>
                                </div>
                                <div class="custom-control custom-checkbox custom-control-inline">
                                    <input type="checkbox" class="custom-control-input" id="bpjsNo" name="status_bpjs[]" value="Tidak Menerima" <?= (empty($_GET['status_bpjs']) || in_array('Tidak Menerima', $_GET['status_bpjs'])) ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="bpjsNo">Non-BPJS</label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label class="text-muted font-weight-bold"><small>Urutkan Berdasarkan</small></label>
                            <select name="sort_by" class="form-control bg-light border-0" style="border-radius: 8px;">
                                <option value="ranking" <?= (isset($_GET['sort_by']) && $_GET['sort_by'] == 'ranking') ? 'selected' : '' ?>>Nilai WP Tertinggi (Ranking)</option>
                                <option value="nama_asc" <?= (isset($_GET['sort_by']) && $_GET['sort_by'] == 'nama_asc') ? 'selected' : '' ?>>Nama Fasilitas (A-Z)</option>
                                <option value="nama_desc" <?= (isset($_GET['sort_by']) && $_GET['sort_by'] == 'nama_desc') ? 'selected' : '' ?>>Nama Fasilitas (Z-A)</option>
                            </select>
                        </div>
                    </div>
                    <div class="text-right border-top pt-3 mt-1">
                        <a href="<?= base_url('ranking') ?>" class="btn btn-light shadow-sm mr-2" style="border-radius: 8px;">Reset Filter</a>
                        <button type="submit" class="btn btn-primer shadow-sm" style="border-radius: 8px;"><i class="fas fa-check mr-1"></i> Terapkan Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="mb-3 text-muted font-weight-bold">
        <i class="fas fa-list-ul mr-1"></i> Menampilkan <?= $totalData ?> dari <?= $totalAwal ?> rekomendasi faskes sesuai filter
    </div>

    <?php if (empty($rankingData)): ?>
        <div class="card shadow-sm border-0 py-5 text-center" style="border-radius: 12px;">
            <div class="card-body">
                <i class="fas fa-folder-open text-muted mb-3" style="font-size: 4rem; opacity: 0.5;"></i>
                <h5 class="font-weight-bold text-dark">Belum Ada Data Ranking atau Data Tidak Ditemukan</h5>
                <p class="text-muted">Jalankan perhitungan WP terlebih dahulu atau ubah filter pencarian Anda.</p>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-primer shadow-sm mt-2" style="border-radius: 8px;">Jalankan Perhitungan Sekarang</a>
            </div>
        </div>
    <?php else: ?>
        <?php foreach ($rankingData as $item): ?>
            <?php 
                $r = $item['ranking'];
                $f = $item['faskes'];
                
                // Set styling kolom ranking
                if ($r == 1) { $bgRank = 'rank-bg-1'; $textRank = '#b45309'; }
                elseif ($r == 2) { $bgRank = 'rank-bg-2'; $textRank = '#334155'; }
                elseif ($r == 3) { $bgRank = 'rank-bg-3'; $textRank = '#78350f'; }
                else { $bgRank = 'rank-bg-other'; $textRank = '#64748b'; }

                $barColor = getProgressColor($item['nilai_preferensi']);
                // Visual bar relasi ke maksimum teoritis 0.35 atau gunakan nilai mentah * 250 untuk visibilitas
                $barWidth = min(($item['nilai_preferensi'] * 250), 100); 
            ?>
            <div class="card card-ranking shadow-sm border-0 mb-3" style="border-radius: 12px; overflow: hidden;">
                <div class="row no-gutters h-100 flex-column flex-md-row">
                    
                    <div class="col-12 col-md-auto d-flex flex-column align-items-center justify-content-center <?= $bgRank ?> border-right" style="min-width: 120px; min-height: 120px;">
                        <small class="text-uppercase font-weight-bold mb-n2 mt-2 mt-md-0" style="color: <?= $textRank ?>; opacity: 0.8; letter-spacing: 2px;">RANK</small>
                        <div style="font-size: 4rem; font-weight: 900; color: <?= $textRank ?>; line-height: 1;">#<?= $r ?></div>
                    </div>

                    <div class="col bg-white p-4 d-flex align-items-center">
                        <div class="d-flex w-100">
                            <div class="flex-shrink-0 mr-4 shadow-sm d-flex justify-content-center align-items-center bg-light" style="width: 110px; height: 110px; border-radius: 12px; border: 1px solid #e5e7eb; overflow: hidden;">
                                <?php if (isset($f['gambar']) && $f['gambar']): ?>
                                    <img src="<?= base_url('uploads/faskes/' . $f['gambar']) ?>" alt="Gambar Faskes" class="w-100 h-100" style="object-fit: cover;">
                                <?php else: ?>
                                    <i class="fas fa-hospital-alt text-muted" style="font-size: 3rem; opacity: 0.4;"></i>
                                <?php endif; ?>
                            </div>
                            
                            <div class="flex-grow-1">
                                <div class="mb-2">
                                    <?php if ($r == 1): ?>
                                        <span class="badge badge-grad-green px-2 py-1 mr-1 shadow-sm"><i class="fas fa-trophy text-warning"></i> TERBAIK UTAMA</span>
                                    <?php elseif ($r == 2 || $r == 3): ?>
                                        <span class="badge badge-grad-blue px-2 py-1 mr-1 shadow-sm"><i class="fas fa-star text-warning"></i> DIREKOMENDASIKAN</span>
                                    <?php endif; ?>

                                    <?php if ($f['id'] == $badgeFasilitasId): ?>
                                        <span class="badge badge-grad-cyan px-2 py-1 mr-1 shadow-sm"><i class="fas fa-bed"></i> FASILITAS RAWAT INAP TERLENGKAP</span>
                                    <?php endif; ?>

                                    <?php if ($f['id'] == $badgeNakesId): ?>
                                        <span class="badge badge-grad-lime px-2 py-1 mr-1 shadow-sm"><i class="fas fa-user-md"></i> TENAGA MEDIS TERBANYAK</span>
                                    <?php endif; ?>
                                    
                                    <?php if ($f['id'] == $badgeJarakId): ?>
                                        <span class="badge badge-warning px-2 py-1 mr-1 shadow-sm text-dark"><i class="fas fa-map-marker-alt"></i> LOKASI TERDEKAT</span>
                                    <?php endif; ?>
                                </div>

                                <h4 class="font-weight-bold mb-1">
                                    <?= getBadgeBpjs($f['status_bpjs']) ?> 
                                    <a href="<?= base_url('ranking/detail/'.$f['id']) ?>" class="text-dark text-decoration-none ml-1"><?= esc($f['nama_faskes']) ?></a>
                                </h4>
                                
                                <div class="text-muted mt-2 mb-2" style="font-size: 14px;">
                                    <i class="fas fa-map-pin mr-1 text-danger"></i> <?= esc($f['alamat']) ?>
                                </div>

                                <div class="row mt-3 text-muted" style="font-size: 13px;">
                                    <div class="col-md-4">
                                        <i class="fas fa-fingerprint mr-1"></i> Kode: <strong><?= esc($f['kode_faskes']) ?></strong>
                                    </div>
                                    <div class="col-md-4">
                                        <i class="fas fa-phone mr-1"></i> Telp: <strong><?= esc($f['telepon'] ?: '-') ?></strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-md-auto d-flex flex-column justify-content-center align-items-center bg-light border-left p-4" style="min-width: 250px;">
                        <span class="text-muted font-weight-bold text-uppercase" style="font-size: 11px; letter-spacing: 1px;">Skor Preferensi (V)</span>
                        
                        <div class="text-primer font-weight-bold my-1" style="font-size: 2.8rem; line-height: 1.2;">
                            <?= number_format($item['nilai_preferensi'], 4) ?>
                        </div>
                        
                        <div class="progress shadow-sm w-100 bg-white border" style="height: 8px; border-radius: 4px;">
                            <div class="progress-bar <?= $barColor ?>" role="progressbar" style="width: <?= $barWidth ?>%"></div>
                        </div>
                        
                        <?= getBadgeNilai($item['nilai_preferensi']) ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>