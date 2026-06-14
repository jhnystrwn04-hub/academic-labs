<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<?php
// Helper Fungsi Lokal untuk Kategori Nilai
function getBadgeNilai($nilai) {
    if ($nilai > 0.05) {
        return '<span class="badge badge-success px-3 py-1 mt-2 font-weight-bold" style="border-radius:6px; font-size:0.85rem;"><i class="fas fa-check-double"></i> Sangat Direkomendasikan</span>';
    } elseif ($nilai > 0.02) {
        return '<span class="badge badge-info px-3 py-1 mt-2 font-weight-bold" style="border-radius:6px; font-size:0.85rem;"><i class="fas fa-check"></i> Direkomendasikan</span>';
    } elseif ($nilai > 0) {
        return '<span class="badge badge-warning text-dark px-3 py-1 mt-2 font-weight-bold" style="border-radius:6px; font-size:0.85rem;"><i class="fas fa-minus"></i> Dipertimbangkan</span>';
    } else {
        return '<span class="badge badge-secondary px-3 py-1 mt-2 font-weight-bold" style="border-radius:6px; font-size:0.85rem;"><i class="fas fa-times"></i> Kurang Sesuai</span>';
    }
}

function getColorBarProgress($nilai) {
    if ($nilai > 0.05) return 'bg-success';
    if ($nilai > 0.02) return 'bg-info';
    if ($nilai > 0)    return 'bg-warning';
    return 'bg-secondary';
}
?>

<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .btn-indigo { background-color: #4f46e5; color: #fff; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: #fff; }
    
    .card-ranking {
        border-radius: 12px;
        border: 1px solid #f1f5f9;
        transition: transform 0.2s, box-shadow 0.2s;
        overflow: hidden;
    }
    .card-ranking:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05) !important;
        border-color: #e2e8f0;
    }
    
    .col-ranking {
        width: 140px;
        min-width: 140px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    
    /* Warna Background Gradient berdasarkan Ranking */
    .rank-bg-1 { background: linear-gradient(135deg, #fef3c7, #fde68a); }
    .rank-bg-2 { background: linear-gradient(135deg, #f8fafc, #e2e8f0); }
    .rank-bg-3 { background: linear-gradient(135deg, #ffedd5, #fed7aa); }
    .rank-bg-other { background: #f1f5f9; }

    /* Warna Teks Angka Ranking */
    .rank-text-1 { color: #b45309; font-size: 3.8rem; line-height: 1; }
    .rank-text-2 { color: #334155; font-size: 3.5rem; line-height: 1; }
    .rank-text-3 { color: #78350f; font-size: 3.2rem; line-height: 1; }
    .rank-text-other { color: #94a3b8; font-size: 2.8rem; line-height: 1; }

    .col-score {
        min-width: 250px;
        background-color: #fafafa;
        border-left: 1px dashed #e2e8f0;
    }
    
    .spec-item { font-size: 0.9rem; color: #475569; }
</style>

<div class="container-fluid py-4">

    <?php if (session()->getFlashdata('info')) : ?>
        <div class="alert alert-info alert-dismissible fade show border-0 shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-info-circle"></i> <?= session()->getFlashdata('info') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="d-flex justify-content-between align-items-end mb-4">
        <div>
            <h3 class="font-weight-bold text-dark m-0">🏆 Hasil Perangkingan</h3>
            <p class="text-muted m-0 mt-1">Daftar rekomendasi Toko Sembako menggunakan metode MOORA.</p>
        </div>
        <div>
            <?php if ($history): ?>
                <a href="<?= base_url('ranking/export-pdf') ?>" class="btn btn-outline-danger shadow-sm mr-2 font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
                <a href="<?= base_url('ranking/export-excel') ?>" class="btn btn-outline-success shadow-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            <?php else: ?>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo shadow-sm font-weight-bold" style="border-radius: 8px;">
                    🚀 Jalankan Perhitungan Baru
                </a>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($history): ?>
        <div class="card shadow-sm mb-4 border-left-indigo" style="border-left: 4px solid #4f46e5; border-radius: 12px;">
            <div class="card-body py-3 px-4">
                <div class="row align-items-center">
                    <div class="col-md-3 mb-2 mb-md-0 border-right">
                        <small class="text-muted d-block font-weight-bold text-uppercase">Tanggal Proses</small>
                        <span class="font-weight-bold text-dark"><i class="far fa-calendar-alt text-indigo"></i> <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></span>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0 border-right">
                        <small class="text-muted d-block font-weight-bold text-uppercase">Metode</small>
                        <span class="font-weight-bold text-dark"><i class="fas fa-brain text-indigo"></i> MOORA</span>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0 border-right">
                        <small class="text-muted d-block font-weight-bold text-uppercase">Total Alternatif</small>
                        <span class="font-weight-bold text-dark"><i class="fas fa-store text-indigo"></i> <?= $history['jumlah_alternatif'] ?> Toko</span>
                    </div>
                    <div class="col-md-3">
                        <small class="text-muted d-block font-weight-bold text-uppercase">Parameter</small>
                        <span class="font-weight-bold text-dark"><i class="fas fa-list-ol text-indigo"></i> <?= $history['jumlah_kriteria'] ?> Kriteria</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4" style="border-radius: 12px; border: none;">
            <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-indigo"><i class="fas fa-filter"></i> Filter & Urutkan Data</h6>
                <button class="btn btn-sm btn-light border" type="button" data-toggle="collapse" data-target="#collapseFilter" aria-expanded="false" aria-controls="collapseFilter">
                    <i class="fas fa-chevron-down"></i> Buka/Tutup
                </button>
            </div>
            <div class="collapse show" id="collapseFilter">
                <div class="card-body bg-light border-top pt-3">
                    <form action="<?= base_url('ranking') ?>" method="GET">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-muted text-sm">Cari Nama / Alamat</label>
                                <input type="text" name="q" class="form-control" style="border-radius: 8px; border: 1px solid #ced4da;" placeholder="Kata kunci..." value="<?= esc($q) ?>">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="font-weight-bold text-muted text-sm">Urutkan Berdasarkan</label>
                                <select name="sort_by" class="form-control" style="border-radius: 8px; border: 1px solid #ced4da;">
                                    <option value="ranking" <?= $sortBy == 'ranking' ? 'selected' : '' ?>>🏆 Ranking Tertinggi (Default)</option>
                                    <option value="skor_terendah" <?= $sortBy == 'skor_terendah' ? 'selected' : '' ?>>📉 Skor Terendah</option>
                                    <option value="nama_asc" <?= $sortBy == 'nama_asc' ? 'selected' : '' ?>>🅰 Nama (A - Z)</option>
                                    <option value="nama_desc" <?= $sortBy == 'nama_desc' ? 'selected' : '' ?>>🆉 Nama (Z - A)</option>
                                </select>
                            </div>
                            <div class="col-md-2 mb-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-indigo btn-block font-weight-bold shadow-sm" style="border-radius: 8px;"><i class="fas fa-search"></i> Terapkan</button>
                            </div>
                        </div>
                        <?php if(!empty($q) || $sortBy != 'ranking'): ?>
                            <div class="text-right">
                                <a href="<?= base_url('ranking') ?>" class="text-danger text-sm font-weight-bold"><i class="fas fa-times"></i> Reset Filter</a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <p class="text-muted font-weight-bold mb-3">
            <i class="fas fa-list"></i> Menampilkan <?= $totalData ?> toko sembako sesuai filter
        </p>

        <?php if (empty($rankingData)): ?>
            <div class="card shadow-sm text-center py-5" style="border-radius: 12px; border: none;">
                <div class="card-body">
                    <i class="fas fa-search text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                    <h5 class="font-weight-bold text-dark">Data tidak ditemukan</h5>
                    <p class="text-muted">Tidak ada toko sembako yang sesuai dengan filter pencarian Anda.</p>
                    <a href="<?= base_url('ranking') ?>" class="btn btn-indigo shadow-sm mt-2">Reset Filter</a>
                </div>
            </div>
        <?php else: ?>
            
            <?php foreach ($rankingData as $item): ?>
                <?php
                    $rank = $item['ranking'];
                    $tokoId = $item['toko_id'];
                    
                    // Setup class rank
                    $bgRankClass = 'rank-bg-other';
                    $textRankClass = 'rank-text-other';
                    if ($rank == 1) { $bgRankClass = 'rank-bg-1'; $textRankClass = 'rank-text-1'; }
                    elseif ($rank == 2) { $bgRankClass = 'rank-bg-2'; $textRankClass = 'rank-text-2'; }
                    elseif ($rank == 3) { $bgRankClass = 'rank-bg-3'; $textRankClass = 'rank-text-3'; }

                    // Kalkulasi progress bar
                    // Shifted untuk MOORA agar bar terlihat representatif walau nilai kecil/negatif (disesuaikan logika lokal)
                    $percent = max(min(($item['nilai_preferensi'] + 0.1) * 200, 100), 0);
                ?>
                <div class="card card-ranking shadow-sm mb-3">
                    <div class="row no-gutters h-100">
                        
                        <div class="col-auto col-ranking <?= $bgRankClass ?> text-center border-right">
                            <span class="font-weight-bold text-muted text-uppercase mb-1" style="font-size: 0.8rem; letter-spacing: 2px;">Peringkat</span>
                            <span class="font-weight-bold <?= $textRankClass ?>">#<?= $rank ?></span>
                            <?php if($rank == 1): ?>
                                <i class="fas fa-crown text-warning mt-1" style="font-size: 1.5rem; filter: drop-shadow(0 2px 2px rgba(0,0,0,0.1));"></i>
                            <?php endif; ?>
                        </div>
                        
                        <div class="col bg-white p-4 d-flex align-items-center">
                            
                            <div class="mr-4 d-none d-sm-block bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 110px; height: 110px; border-radius: 12px; border: 1px solid #e2e8f0; flex-shrink: 0;">
                                <i class="fas fa-store text-muted" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                            
                            <div class="w-100">
                                <div class="mb-2">
                                    <?php if ($rank == 1): ?>
                                        <span class="badge px-3 py-1 text-white mr-1 shadow-sm" style="background: linear-gradient(90deg, #10b981, #059669); border-radius: 6px;"><i class="fas fa-trophy"></i> TERBAIK</span>
                                    <?php elseif ($rank <= 3): ?>
                                        <span class="badge px-3 py-1 text-white mr-1 shadow-sm" style="background: linear-gradient(90deg, #3b82f6, #2563eb); border-radius: 6px;"><i class="fas fa-star"></i> DIREKOMENDASIKAN</span>
                                    <?php endif; ?>

                                    <?php if ($tokoId == $badgeValueId): ?>
                                        <span class="badge px-3 py-1 text-dark mr-1 shadow-sm" style="background: linear-gradient(90deg, #fbbf24, #d97706); border-radius: 6px;"><i class="fas fa-gem"></i> VALUE TERBAIK</span>
                                    <?php endif; ?>

                                    <?php if ($tokoId == $badgePilihanId): ?>
                                        <span class="badge px-3 py-1 text-dark mr-1 shadow-sm" style="background: linear-gradient(90deg, #6ee7b7, #059669); border-radius: 6px;"><i class="fas fa-map-marker-alt"></i> AKSES MUDAH</span>
                                    <?php endif; ?>
                                </div>

                                <div class="d-flex align-items-center mb-1">
                                    <span class="badge badge-dark mr-2 border shadow-sm"><?= esc($item['kode_toko']) ?></span>
                                    <a href="<?= base_url('ranking/detail/' . $tokoId) ?>" class="text-decoration-none text-dark">
                                        <h5 class="font-weight-bold m-0"><?= esc($item['nama_toko']) ?></h5>
                                    </a>
                                </div>
                                
                                <p class="text-muted mb-2" style="font-size: 0.95rem; line-height: 1.4;">
                                    <i class="fas fa-map-marker-alt mr-1"></i> <?= esc($item['alamat']) ?>
                                </p>
                                
                                <div class="row mt-2 pt-2 border-top">
                                    <div class="col-sm-6 mb-1 spec-item">
                                        <i class="fas fa-phone fa-fw text-indigo"></i> <strong>Kontak:</strong> <?= esc($item['kontak'] ?: '-') ?>
                                    </div>
                                    <div class="col-sm-6 mb-1 spec-item">
                                        <i class="fas fa-clock fa-fw text-indigo"></i> <strong>Jam Operasi:</strong> <?= esc($item['jam_operasional'] ?: '-') ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-auto col-score p-4 d-flex flex-column justify-content-center text-center">
                            <span class="font-weight-bold text-muted text-uppercase mb-1" style="font-size: 0.75rem; letter-spacing: 1px;">Skor Preferensi MOORA</span>
                            
                            <div class="font-weight-bold text-indigo" style="font-size: 2.8rem; line-height: 1;">
                                <?= number_format($item['nilai_preferensi'], 4) ?>
                            </div>
                            
                            <div class="progress mt-3 shadow-sm bg-white border" style="height: 8px; border-radius: 4px; overflow: hidden;">
                                <div class="progress-bar <?= getColorBarProgress($item['nilai_preferensi']) ?>" role="progressbar" style="width: <?= $percent ?>%"></div>
                            </div>
                            
                            <?= getBadgeNilai($item['nilai_preferensi']) ?>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>

        <?php endif; ?>
    <?php else: ?>
        <div class="card shadow-sm text-center py-5" style="border-radius: 12px; border: none;">
            <div class="card-body">
                <div class="mb-4">
                    <span class="bg-light p-4 rounded-circle d-inline-block">
                        <i class="fas fa-calculator text-indigo" style="font-size: 4rem;"></i>
                    </span>
                </div>
                <h4 class="font-weight-bold text-dark">Belum Ada Data Ranking</h4>
                <p class="text-muted mx-auto" style="max-width: 500px;">Sistem belum menemukan riwayat perhitungan SPK. Silakan masuk ke menu perhitungan untuk memproses matriks keputusan dan melihat rekomendasi terbaik.</p>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo btn-lg shadow-sm mt-3 font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-rocket"></i> Jalankan Perhitungan Sekarang
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>
