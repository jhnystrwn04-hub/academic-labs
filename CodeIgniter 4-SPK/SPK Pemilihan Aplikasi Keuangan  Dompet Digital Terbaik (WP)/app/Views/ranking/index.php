<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Inline helper function sesuai instruksi
function getBadgeNilai($nilai) {
    if ($nilai >= 0.16) {
        return '<span class="badge badge-success px-3 py-2 shadow-sm" style="border-radius: 6px;"><i class="fas fa-check-circle mr-1"></i> Sangat Layak / Terbaik</span>';
    } elseif ($nilai >= 0.14) {
        return '<span class="badge badge-info px-3 py-2 shadow-sm" style="border-radius: 6px;"><i class="fas fa-check mr-1"></i> Layak / Rekomendasi</span>';
    } else {
        return '<span class="badge badge-secondary px-3 py-2 shadow-sm" style="border-radius: 6px;"><i class="fas fa-minus-circle mr-1"></i> Cukup</span>';
    }
}
?>

<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .btn-indigo { background-color: #4f46e5; color: white; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .btn-outline-indigo { color: #4f46e5; border-color: #4f46e5; }
    .btn-outline-indigo:hover { background-color: #4f46e5; color: white; }
    
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    
    /* Layout Ranking Horizontal Khusus */
    .rank-card { 
        border-radius: 12px; 
        border: 1px solid #e2e8f0; 
        overflow: hidden; 
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .rank-card:hover { 
        transform: translateY(-3px); 
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); 
    }
    
    /* Kolom Ranking Gradients */
    .col-rank { width: 130px; display: flex; align-items: center; justify-content: center; border-right: 1px solid #e2e8f0; }
    .rank-bg-1 { background: linear-gradient(135deg, #fef3c7, #fde68a); }
    .rank-text-1 { color: #b45309; font-size: 3.5rem; line-height: 1; }
    
    .rank-bg-2 { background: linear-gradient(135deg, #f8fafc, #e2e8f0); }
    .rank-text-2 { color: #334155; font-size: 3.5rem; line-height: 1; }
    
    .rank-bg-3 { background: linear-gradient(135deg, #ffedd5, #fed7aa); }
    .rank-text-3 { color: #78350f; font-size: 3.5rem; line-height: 1; }
    
    .rank-bg-other { background: #f1f5f9; }
    .rank-text-other { color: #64748b; font-size: 3rem; line-height: 1; }

    /* Badges Gradient Khusus */
    .badge-terbaik { background: linear-gradient(90deg, #10b981, #059669); color: white; }
    .badge-rekomendasi { background: linear-gradient(90deg, #3b82f6, #2563eb); color: white; }
    .badge-value { background: linear-gradient(90deg, #f59e0b, #d97706); color: white; }
    .badge-k1 { background: linear-gradient(90deg, #06b6d4, #0891b2); color: white; }
</style>

<div class="container-fluid">

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success" style="border-radius: 8px;"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (!$lastHistory): ?>
        <div class="card card-custom text-center py-5">
            <div class="card-body">
                <i class="fas fa-chart-bar fa-4x text-muted mb-4"></i>
                <h4 class="font-weight-bold text-dark">Belum Ada Data Ranking</h4>
                <p class="text-muted">Perhitungan Sistem Pendukung Keputusan (WP) belum pernah dijalankan.</p>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo px-4 py-2 mt-2" style="border-radius: 8px;">
                    🚀 Jalankan Perhitungan Sekarang
                </a>
            </div>
        </div>
    <?php else: ?>

        <div class="card card-custom mb-3 bg-white">
            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-center">
                <div>
                    <h4 class="m-0 font-weight-bold text-indigo">🏆 Papan Peringkat Dompet Digital</h4>
                    <p class="text-muted m-0 small mt-1">
                        Dihitung pada: <strong><?= date('d M Y, H:i', strtotime($lastHistory['tanggal_hitung'])) ?></strong> 
                        &bull; Alternatif: <strong><?= $lastHistory['jumlah_alternatif'] ?></strong> 
                        &bull; Kriteria: <strong><?= $lastHistory['jumlah_kriteria'] ?></strong>
                    </p>
                </div>
                <div class="mt-3 mt-md-0 d-flex gap-2">
                    <a href="<?= base_url('ranking/export-excel') ?>" class="btn btn-outline-success font-weight-bold" style="border-radius: 8px;"><i class="fas fa-file-excel mr-1"></i> Export Excel</a>
                    <a href="<?= base_url('ranking/export-pdf') ?>" class="btn btn-outline-danger font-weight-bold" style="border-radius: 8px;"><i class="fas fa-file-pdf mr-1"></i> Export PDF</a>
                </div>
            </div>
        </div>

        <div class="card card-custom mb-4">
            <div class="card-header bg-light py-2 px-4 border-bottom-0 d-flex justify-content-between align-items-center" data-toggle="collapse" data-target="#filterCollapse" style="cursor: pointer;">
                <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-filter mr-1"></i> Filter & Urutkan Data</h6>
                <i class="fas fa-chevron-down text-muted"></i>
            </div>
            <div id="filterCollapse" class="collapse <?= isset($_GET['q']) || isset($_GET['sort_by']) ? 'show' : '' ?>">
                <div class="card-body border-top p-4">
                    <form action="<?= base_url('ranking') ?>" method="get">
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label class="small font-weight-bold text-muted">Cari Nama / Kode</label>
                                <input type="text" name="q" class="form-control" placeholder="Ketik kata kunci..." value="<?= esc($_GET['q'] ?? '') ?>" style="border-radius: 8px;">
                            </div>
                            <div class="col-md-4 form-group">
                                <label class="small font-weight-bold text-muted">Urutkan Berdasarkan</label>
                                <select name="sort_by" class="form-control" style="border-radius: 8px;">
                                    <option value="ranking" <?= ($_GET['sort_by'] ?? '') == 'ranking' ? 'selected' : '' ?>>🏆 Ranking Tertinggi (Default)</option>
                                    <option value="skor_asc" <?= ($_GET['sort_by'] ?? '') == 'skor_asc' ? 'selected' : '' ?>>📉 Skor Preferensi Terendah</option>
                                    <option value="nama_asc" <?= ($_GET['sort_by'] ?? '') == 'nama_asc' ? 'selected' : '' ?>>A-Z Nama Dompet Digital</option>
                                    <option value="nama_desc" <?= ($_GET['sort_by'] ?? '') == 'nama_desc' ? 'selected' : '' ?>>Z-A Nama Dompet Digital</option>
                                </select>
                            </div>
                            <div class="col-md-2 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-indigo w-100 font-weight-bold" style="border-radius: 8px;">Terapkan</button>
                            </div>
                        </div>
                        <?php if(isset($_GET['q']) || isset($_GET['sort_by'])): ?>
                            <a href="<?= base_url('ranking') ?>" class="btn btn-sm btn-light border mt-2" style="border-radius: 6px;"><i class="fas fa-times"></i> Reset Filter</a>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <span class="font-weight-bold text-muted">Menampilkan <?= $totalData ?> Dompet Digital sesuai filter.</span>
        </div>

        <?php if(empty($rankingData)): ?>
            <div class="alert alert-light text-center py-4 border" style="border-radius: 12px;">
                <i class="fas fa-search fa-2x text-muted mb-2 d-block"></i>
                Tidak ada data yang cocok dengan filter pencarian Anda.
            </div>
        <?php else: ?>
            <div class="d-flex flex-column gap-3 mb-5">
                <?php foreach($rankingData as $r): ?>
                    <?php
                        // Logika Tampilan Ranking
                        $rankClassBg = 'rank-bg-other';
                        $rankClassTxt = 'rank-text-other';
                        $rankNumber = '#' . $r['ranking'];
                        
                        if ($r['ranking'] == 1) {
                            $rankClassBg = 'rank-bg-1'; $rankClassTxt = 'rank-text-1';
                        } elseif ($r['ranking'] == 2) {
                            $rankClassBg = 'rank-bg-2'; $rankClassTxt = 'rank-text-2';
                        } elseif ($r['ranking'] == 3) {
                            $rankClassBg = 'rank-bg-3'; $rankClassTxt = 'rank-text-3';
                        }
                    ?>
                    
                    <div class="card rank-card bg-white d-flex flex-md-row shadow-sm mb-3">
                        
                        <div class="col-rank <?= $rankClassBg ?> text-center py-4">
                            <span class="font-weight-bold <?= $rankClassTxt ?>"><?= $rankNumber ?></span>
                        </div>

                        <div class="col p-4">
                            <div class="d-flex flex-column flex-md-row">
                                <div class="mr-md-4 mb-3 mb-md-0 d-flex justify-content-center align-items-center bg-light border shadow-sm" style="width: 110px; height: 110px; border-radius: 12px; flex-shrink: 0;">
                                    <h2 class="text-muted m-0 font-weight-bold"><?= substr($r['detail']['nama_ecommerce'], 0, 2) ?></h2>
                                </div>
                                
                                <div class="w-100">
                                    <div class="mb-2">
                                        <?php if($r['ranking'] == 1): ?>
                                            <span class="badge badge-terbaik px-2 py-1 mb-1 mr-1" style="border-radius: 6px; font-size: 0.75rem;"><i class="fas fa-trophy"></i> TERBAIK</span>
                                        <?php elseif($r['ranking'] <= 3): ?>
                                            <span class="badge badge-rekomendasi px-2 py-1 mb-1 mr-1" style="border-radius: 6px; font-size: 0.75rem;"><i class="fas fa-star"></i> DIREKOMENDASIKAN</span>
                                        <?php endif; ?>

                                        <?php if($r['ecommerce_id'] == $badgeValueId): ?>
                                            <span class="badge badge-value px-2 py-1 mb-1 mr-1" style="border-radius: 6px; font-size: 0.75rem;"><i class="fas fa-gem"></i> NILAI WP TERTINGGI</span>
                                        <?php endif; ?>

                                        <?php if($r['ecommerce_id'] == $badgeKolom1Id): ?>
                                            <span class="badge badge-k1 px-2 py-1 mb-1 mr-1" style="border-radius: 6px; font-size: 0.75rem;"><i class="fas fa-text-width"></i> KARAKTER NAMA TERPANJANG</span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h4 class="font-weight-bold text-dark m-0 d-flex align-items-center gap-2">
                                        <a href="<?= base_url('ranking/detail/'.$r['ecommerce_id']) ?>" class="text-dark text-decoration-none hover-indigo">
                                            <?= esc($r['detail']['nama_ecommerce']) ?>
                                        </a>
                                        <span class="badge badge-light border ml-2" style="font-size: 0.8rem; font-weight: normal;"><?= esc($r['detail']['kode_ecommerce']) ?></span>
                                    </h4>
                                    
                                    <div class="text-indigo small font-weight-bold mt-1 mb-2">
                                        <i class="fas fa-link mr-1"></i> <a href="<?= esc($r['detail']['url_website']) ?>" target="_blank" class="text-indigo"><?= esc($r['detail']['url_website']) ?: '-' ?></a>
                                    </div>

                                    <p class="text-muted small m-0" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <i class="fas fa-quote-left mr-1 opacity-50"></i> <?= esc($r['detail']['deskripsi']) ?: 'Tidak ada deskripsi tersedia.' ?>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-light p-4 d-flex flex-column justify-content-center text-center" style="min-width: 250px; border-left: 1px dashed #cbd5e1;">
                            <span class="text-muted small font-weight-bold text-uppercase tracking-wide mb-1">Skor Preferensi (WP)</span>
                            <span class="text-indigo font-weight-bold" style="font-size: 2.8rem; line-height: 1;">
                                <?= number_format($r['nilai_preferensi'], 4) ?>
                            </span>
                            
                            <div class="progress my-3 mx-auto shadow-sm" style="height: 8px; border-radius: 4px; width: 80%;">
                                <?php 
                                    $pct = min($r['nilai_preferensi'] * 500, 100); 
                                    $bgClass = $r['nilai_preferensi'] >= 0.16 ? 'bg-success' : ($r['nilai_preferensi'] >= 0.14 ? 'bg-info' : 'bg-secondary');
                                ?>
                                <div class="progress-bar <?= $bgClass ?>" style="width: <?= $pct ?>%"></div>
                            </div>

                            <div>
                                <?= getBadgeNilai($r['nilai_preferensi']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<style>
    .hover-indigo:hover { color: #4f46e5 !important; }
    .tracking-wide { letter-spacing: 0.05em; }
</style>
<?= $this->endSection() ?>

