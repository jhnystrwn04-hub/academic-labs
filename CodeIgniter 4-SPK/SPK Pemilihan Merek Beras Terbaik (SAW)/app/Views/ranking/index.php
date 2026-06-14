<?= $this->extend('layouts/main') ?>

<?php
// Inline helper untuk styling badge status berdasarkan nilai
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
    .btn-indigo { background-color: #d97706; color: white; border-radius: 8px; font-weight: 600;}
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); overflow: hidden; }
    
    /* Rank Column Gradients */
    .rank-bg-1 { background: linear-gradient(135deg, #fef3c7, #fde68a); }
    .rank-bg-2 { background: linear-gradient(135deg, #f8fafc, #e2e8f0); }
    .rank-bg-3 { background: linear-gradient(135deg, #ffedd5, #fed7aa); }
    .rank-bg-other { background: #f1f5f9; }
    
    /* Rank Text Colors */
    .rank-text-1 { color: #b45309; }
    .rank-text-2 { color: #334155; }
    .rank-text-3 { color: #78350f; }
    .rank-text-other { color: #64748b; }
    
    .rank-number { font-size: 3.5rem; font-weight: 800; line-height: 1; }
    
    /* Custom Badges */
    .badge-gradient-green { background: linear-gradient(90deg, #10b981, #059669); color: white; }
    .badge-gradient-blue { background: linear-gradient(90deg, #3b82f6, #2563eb); color: white; }
    .badge-gradient-yellow { background: linear-gradient(90deg, #f59e0b, #d97706); color: white; }
    .badge-gradient-cyan { background: linear-gradient(90deg, #06b6d4, #0891b2); color: white; }
</style>

<div class="container-fluid py-4">

    <div class="card card-custom mb-4">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h4 class="font-weight-bold text-dark mb-1"><i class="fas fa-trophy text-warning mr-2"></i> Hasil Akhir Peringkat (SAW)</h4>
                <?php if($history): ?>
                    <p class="text-muted small mb-0">Riwayat Terakhir: <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?> | <?= $history['jumlah_alternatif'] ?> Alternatif | <?= $history['jumlah_kriteria'] ?> Kriteria</p>
                <?php else: ?>
                    <p class="text-muted small mb-0">Belum ada data riwayat perhitungan.</p>
                <?php endif; ?>
            </div>
            <div class="d-flex mt-3 mt-md-0" style="gap: 10px;">
                <?php if($history): ?>
                    <a href="<?= base_url('ranking/export-pdf') ?>" class="btn btn-outline-danger shadow-sm" style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-file-pdf mr-1"></i> Export PDF
                    </a>
                    <a href="<?= base_url('ranking/export-excel') ?>" class="btn btn-outline-success shadow-sm" style="border-radius: 8px; font-weight: 600;">
                        <i class="fas fa-file-excel mr-1"></i> Export Excel
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo shadow-sm">
                        <i class="fas fa-rocket mr-1"></i> Jalankan Perhitungan Baru
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if($history): ?>
    
        <div class="card card-custom mb-4 bg-light border">
            <div class="card-header bg-transparent border-bottom-0 pt-3 pb-0">
                <button class="btn btn-sm btn-outline-indigo font-weight-bold shadow-sm" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                    <i class="fas fa-filter mr-1"></i> Tampilkan / Sembunyikan Filter
                </button>
            </div>
            <div class="collapse show" id="collapseFilter">
                <div class="card-body">
                    <form action="<?= base_url('ranking') ?>" method="GET">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold text-muted small">Filter Jenis Beras</label>
                                <div class="bg-white border rounded p-2 shadow-sm" style="max-height: 120px; overflow-y: auto;">
                                    <?php foreach($listJenisBeras as $jenis): ?>
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" name="jenis[]" value="<?= esc($jenis) ?>" id="chk_<?= esc($jenis) ?>" <?= in_array($jenis, $filterJenis) ? 'checked' : '' ?>>
                                            <label class="custom-control-label small" for="chk_<?= esc($jenis) ?>"><?= esc($jenis) ?></label>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold text-muted small">Batas Harga Maksimal</label>
                                <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                                    <div class="input-group-prepend"><span class="input-group-text bg-white border-0">Rp</span></div>
                                    <input type="number" name="max_harga" class="form-control border-0" placeholder="Contoh: 70000" value="<?= esc($filterMaxHarga) ?>">
                                </div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold text-muted small">Urutkan Berdasarkan</label>
                                <select name="sort_by" class="form-control border-0 shadow-sm" style="border-radius: 8px;">
                                    <option value="ranking" <?= $sortBy == 'ranking' ? 'selected' : '' ?>>🏆 Nilai Preferensi SAW (Rekomendasi Utama)</option>
                                    <option value="harga_asc" <?= $sortBy == 'harga_asc' ? 'selected' : '' ?>>💸 Harga Termurah ke Termahal</option>
                                    <option value="harga_desc" <?= $sortBy == 'harga_desc' ? 'selected' : '' ?>>💎 Harga Termahal ke Termurah</option>
                                    <option value="nama_asc" <?= $sortBy == 'nama_asc' ? 'selected' : '' ?>>A-Z Nama Beras</option>
                                </select>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end border-top pt-3 mt-2" style="gap: 10px;">
                            <a href="<?= base_url('ranking') ?>" class="btn btn-light shadow-sm" style="border-radius: 8px;">Reset</a>
                            <button type="submit" class="btn btn-indigo shadow-sm px-4">Terapkan Filter</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <p class="font-weight-bold text-muted">Menampilkan <?= count($ranking) ?> dari <?= $history['jumlah_alternatif'] ?> data beras sesuai filter.</p>

        <?php if(empty($ranking)): ?>
            <div class="alert alert-warning border-0 shadow-sm text-center py-5" style="border-radius: 12px;">
                <i class="fas fa-search fa-3x mb-3 text-warning"></i>
                <h5 class="font-weight-bold">Tidak Ada Hasil</h5>
                <p class="mb-0 text-muted">Tidak ada data beras yang sesuai dengan kriteria filter Anda.</p>
            </div>
        <?php endif; ?>

        <?php foreach($ranking as $item): ?>
            <?php 
                $r = $item['ranking'];
                // Tentukan Styling berdasarkan rank
                $bgClass = 'rank-bg-other';
                $textClass = 'rank-text-other';
                if ($r == 1) { $bgClass = 'rank-bg-1'; $textClass = 'rank-text-1'; }
                elseif ($r == 2) { $bgClass = 'rank-bg-2'; $textClass = 'rank-text-2'; }
                elseif ($r == 3) { $bgClass = 'rank-bg-3'; $textClass = 'rank-text-3'; }

                // Hitung persen skor
                $skor = $item['nilai_preferensi'];
                $pct = min($skor * 100, 100);
                $barColor = 'bg-secondary';
                if ($skor >= 0.8) $barColor = 'bg-success';
                elseif ($skor >= 0.6) $barColor = 'bg-info';
                elseif ($skor >= 0.4) $barColor = 'bg-warning';
            ?>
            <div class="card card-custom mb-4 shadow-sm border-0">
                <div class="row flex-column flex-md-row g-0 h-100">
                    
                    <div class="col-md-auto col-12 <?= $bgClass ?> d-flex align-items-center justify-content-center border-right" style="width: 100%; min-width: 130px; max-width: 100%;">
                        <div class="text-center">
                            <span class="small font-weight-bold text-uppercase d-block mb-1" style="opacity: 0.7; letter-spacing: 1px;">Peringkat</span>
                            <div class="rank-number <?= $textClass ?>">#<?= $r ?></div>
                        </div>
                    </div>
                    
                    <div class="col bg-white p-4">
                        <div class="d-flex flex-wrap flex-md-nowrap">
                            <div class="mr-4 mb-3 mb-md-0 flex-shrink-0">
                                <?php if(!empty($item['gambar'])): ?>
                                    <img src="<?= base_url('uploads/beras/'.$item['gambar']) ?>" alt="<?= esc($item['nama_beras']) ?>" class="shadow-sm rounded border p-1" style="width: 120px; height: 120px; object-fit: contain;">
                                <?php else: ?>
                                    <div class="bg-light rounded d-flex align-items-center justify-content-center text-muted border shadow-sm" style="width: 120px; height: 120px;">
                                        <i class="fas fa-box fa-2x"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="flex-grow-1">
                                <div class="mb-2 d-flex flex-wrap" style="gap: 5px;">
                                    <?php if($r == 1): ?>
                                        <span class="badge badge-gradient-green px-2 py-1 shadow-sm"><i class="fas fa-crown mr-1 text-warning"></i> TERBAIK #1</span>
                                    <?php elseif($r <= 3): ?>
                                        <span class="badge badge-gradient-blue px-2 py-1 shadow-sm"><i class="fas fa-thumbs-up mr-1"></i> DIREKOMENDASIKAN</span>
                                    <?php endif; ?>
                                    
                                    <?php if($item['id'] == $badgeValueId): ?>
                                        <span class="badge badge-gradient-yellow px-2 py-1 shadow-sm"><i class="fas fa-coins mr-1"></i> VALUE TERBAIK</span>
                                    <?php endif; ?>

                                    <?php if($item['id'] == $badgeHargaId): ?>
                                        <span class="badge badge-gradient-cyan px-2 py-1 shadow-sm"><i class="fas fa-tag mr-1"></i> HARGA TERMURAH</span>
                                    <?php endif; ?>
                                </div>
                                
                                <h4 class="font-weight-bold text-dark mb-1">
                                    <a href="<?= base_url('ranking/detail/'.$item['id']) ?>" class="text-dark text-decoration-none hover-indigo"><?= esc($item['nama_beras']) ?></a>
                                    <span class="badge" style="background-color: #fef3c7; color: #b45309; font-size: 0.8rem; vertical-align: middle; margin-left: 5px;"><?= esc($item['jenis_beras']) ?></span>
                                </h4>
                                
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-industry mr-1"></i> <?= esc($item['produsen'] ?: 'Tidak diketahui') ?> &nbsp;|&nbsp; 
                                    <i class="fas fa-box-open mr-1"></i> Kemasan <?= esc($item['kemasan']) ?> &nbsp;|&nbsp;
                                    <i class="fas fa-qrcode mr-1"></i> <?= esc($item['kode_beras']) ?>
                                </p>

                                <div class="row mt-2">
                                    <div class="col-sm-6 col-md-4 mb-2">
                                        <div class="bg-light p-2 rounded border border-light">
                                            <span class="d-block small text-muted font-weight-bold text-uppercase">Harga per <?= esc($item['kemasan']) ?></span>
                                            <span class="d-block font-weight-bold text-success" style="font-size: 1.1rem;">Rp <?= number_format($item['harga_per_kg'], 0, ',', '.') ?></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-8 mb-2 d-flex align-items-center">
                                        <p class="small text-muted mb-0 font-italic" style="line-height: 1.3;">
                                            <?= esc(strlen($item['deskripsi']) > 80 ? substr($item['deskripsi'], 0, 80) . '...' : $item['deskripsi']) ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-auto bg-light border-left p-4 d-flex flex-column justify-content-center text-center" style="min-width: 250px;">
                        <span class="small font-weight-bold text-uppercase text-muted mb-1" style="letter-spacing: 1px;">Skor Preferensi SAW</span>
                        <div class="font-weight-bold text-indigo" style="font-size: 2.8rem; line-height: 1;"><?= number_format($skor, 4) ?></div>
                        
                        <div class="progress mt-3 mb-2 bg-white shadow-sm" style="height: 8px; border-radius: 4px;">
                            <div class="progress-bar <?= $barColor ?>" role="progressbar" style="width: <?= $pct ?>%"></div>
                        </div>
                        
                        <div class="mt-1">
                            <?= getBadgeNilaiLokal($skor) ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

    <?php else: ?>
        <div class="card card-custom border-0 shadow-sm text-center py-5 mt-4" style="border-radius: 12px; background-color: #f8fafc;">
            <div class="card-body">
                <i class="fas fa-clipboard-list fa-4x mb-4 text-indigo" style="opacity: 0.5;"></i>
                <h4 class="font-weight-bold text-dark">Belum Ada Data Peringkat</h4>
                <p class="text-muted mb-4">Sistem SPK belum mengeksekusi perhitungan matriks. Silakan jalankan proses perhitungan terlebih dahulu untuk melihat rekomendasi beras terbaik.</p>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo btn-lg shadow-sm px-5" style="border-radius: 8px;">
                    <i class="fas fa-rocket mr-2"></i> Jalankan Perhitungan Sekarang
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>