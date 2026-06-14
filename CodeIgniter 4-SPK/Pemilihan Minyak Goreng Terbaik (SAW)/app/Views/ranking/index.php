<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
// Helper Badge Kategori
function getBadgeNilai($nilai) {
    if ($nilai >= 0.8) return '<span class="badge badge-success px-3 py-1 shadow-sm"><i class="fas fa-check-double mr-1"></i> Sangat Layak</span>';
    if ($nilai >= 0.6) return '<span class="badge badge-primary px-3 py-1 shadow-sm"><i class="fas fa-check mr-1"></i> Layak</span>';
    if ($nilai >= 0.4) return '<span class="badge badge-warning text-dark px-3 py-1 shadow-sm"><i class="fas fa-minus mr-1"></i> Dipertimbangkan</span>';
    return '<span class="badge badge-secondary px-3 py-1 shadow-sm"><i class="fas fa-times mr-1"></i> Tidak Layak</span>';
}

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
    .btn-outline-indigo { border: 1px solid #4f46e5; color: #4f46e5; border-radius: 8px; }
    .btn-outline-indigo:hover { background-color: #4f46e5; color: white; }
    
    .card-ranking { border-radius: 16px; border: 0; overflow: hidden; transition: transform 0.2s; }
    .card-ranking:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.08) !important; }
    
    /* Gradients for Ranks */
    .rank-bg-1 { background: linear-gradient(135deg, #fef3c7, #fde68a); }
    .rank-bg-2 { background: linear-gradient(135deg, #f8fafc, #e2e8f0); }
    .rank-bg-3 { background: linear-gradient(135deg, #ffedd5, #fed7aa); }
    .rank-bg-other { background: #f1f5f9; }
    
    .rank-text-1 { color: #b45309; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); }
    .rank-text-2 { color: #334155; text-shadow: 1px 1px 0 rgba(255,255,255,0.7); }
    .rank-text-3 { color: #78350f; text-shadow: 1px 1px 0 rgba(255,255,255,0.5); }
    .rank-text-other { color: #64748b; }
    
    .img-entity { width: 110px; height: 110px; object-fit: contain; background: #fff; border: 1px solid #f1f5f9; }
    .text-indigo { color: #4f46e5 !important; }
</style>

<div class="container-fluid py-4">

    <?php if (session()->getFlashdata('warning')) : ?>
        <div class="alert alert-warning alert-dismissible fade show border-0 shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-info-circle mr-2"></i><?= session()->getFlashdata('warning') ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php endif; ?>

    <?php if ($history) : ?>
        <div class="row mb-4 align-items-center">
            <div class="col-md-6">
                <div class="d-flex flex-column">
                    <h3 class="font-weight-bold text-dark mb-1">Peringkat Alternatif Terbaik</h3>
                    <p class="text-muted m-0">
                        Berdasarkan perhitungan <span class="font-weight-bold">SAW</span> tanggal <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?>
                        &bull; <?= $history['jumlah_alternatif'] ?> Alternatif &bull; <?= $history['jumlah_kriteria'] ?> Kriteria
                    </p>
                </div>
            </div>
            <div class="col-md-6 text-md-right mt-3 mt-md-0">
                <a href="<?= base_url('ranking/export-pdf') ?>" class="btn btn-outline-danger shadow-sm font-weight-bold mr-2" style="border-radius: 8px;">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                </a>
                <a href="<?= base_url('ranking/export-excel') ?>" class="btn btn-outline-success shadow-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-file-excel mr-1"></i> Export Excel
                </a>
            </div>
        </div>

        <div class="card shadow-sm mb-4" style="border-radius: 12px; border: 0;">
            <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center" data-toggle="collapse" data-target="#filterCollapse" style="cursor: pointer;">
                <h6 class="m-0 font-weight-bold text-dark"><i class="fas fa-filter text-indigo mr-2"></i>Filter & Pengurutan</h6>
                <i class="fas fa-chevron-down text-muted"></i>
            </div>
            <div id="filterCollapse" class="collapse <?= !empty($req) ? 'show' : '' ?>">
                <div class="card-body bg-light border-top">
                    <form action="<?= base_url('ranking') ?>" method="get">
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label class="small font-weight-bold text-muted">Pencarian Merek</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text bg-white border-0"><i class="fas fa-search text-muted"></i></span></div>
                                    <input type="text" name="q" class="form-control border-0" placeholder="Ketik nama minyak..." value="<?= esc($req['q'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="small font-weight-bold text-muted">Budget Max (Harga)</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text bg-white border-0">Rp</span></div>
                                    <input type="number" name="harga_max" class="form-control border-0" placeholder="Semua Harga" value="<?= esc($req['harga_max'] ?? '') ?>">
                                </div>
                            </div>
                            <div class="col-md-3 form-group">
                                <label class="small font-weight-bold text-muted">Urutkan Berdasarkan</label>
                                <select name="sort_by" class="form-control border-0">
                                    <option value="ranking" <?= ($req['sort_by'] ?? '') == 'ranking' ? 'selected' : '' ?>>🏆 Ranking Tertinggi</option>
                                    <option value="skor_terendah" <?= ($req['sort_by'] ?? '') == 'skor_terendah' ? 'selected' : '' ?>>📉 Ranking Terendah</option>
                                    <option value="nama_asc" <?= ($req['sort_by'] ?? '') == 'nama_asc' ? 'selected' : '' ?>>A-Z Nama Produk</option>
                                    <option value="nama_desc" <?= ($req['sort_by'] ?? '') == 'nama_desc' ? 'selected' : '' ?>>Z-A Nama Produk</option>
                                </select>
                            </div>
                            <div class="col-md-2 form-group d-flex align-items-end">
                                <button type="submit" class="btn btn-indigo w-100 font-weight-bold shadow-sm">Terapkan</button>
                            </div>
                        </div>
                        <?php if (!empty($req)): ?>
                            <div class="text-right mt-2">
                                <a href="<?= base_url('ranking') ?>" class="text-danger small font-weight-bold"><i class="fas fa-times mr-1"></i>Reset Filter</a>
                            </div>
                        <?php endif; ?>
                    </form>
                </div>
            </div>
        </div>

        <div class="mb-3 text-muted small font-weight-bold">
            <i class="fas fa-info-circle mr-1"></i> Menampilkan <?= count($ranking) ?> dari <?= $totalData ?> minyak goreng sesuai filter.
        </div>

        <?php if (!empty($ranking)): ?>
            <?php foreach ($ranking as $r): ?>
                <?php 
                    $rank = $r['ranking'];
                    $bgClass = $rank == 1 ? 'rank-bg-1' : ($rank == 2 ? 'rank-bg-2' : ($rank == 3 ? 'rank-bg-3' : 'rank-bg-other'));
                    $textClass = $rank == 1 ? 'rank-text-1' : ($rank == 2 ? 'rank-text-2' : ($rank == 3 ? 'rank-text-3' : 'rank-text-other'));
                ?>
                <div class="card card-ranking shadow-sm mb-4">
                    <div class="row h-100 flex-column flex-md-row m-0">
                        
                        <div class="col-md-2 col-12 d-flex align-items-center justify-content-center py-4 py-md-0 <?= $bgClass ?>">
                            <div class="text-center">
                                <small class="d-block font-weight-bold <?= $textClass ?> opacity-75 mb-n2 text-uppercase">Peringkat</small>
                                <span class="font-weight-bold <?= $textClass ?>" style="font-size: 3.5rem; line-height: 1;">#<?= $rank ?></span>
                            </div>
                        </div>

                        <div class="col-md-7 col-12 bg-white p-4">
                            <div class="d-flex flex-column flex-sm-row">
                                <?php if(!empty($r['detail']['gambar']) && file_exists(FCPATH . 'uploads/alternatif/' . $r['detail']['gambar'])): ?>
                                    <img src="<?= base_url('uploads/alternatif/' . $r['detail']['gambar']) ?>" alt="Entity Image" class="img-entity rounded shadow-sm mb-3 mb-sm-0 mr-sm-4" style="object-fit:cover;">
                                <?php else: ?>
                                    <img src="<?= base_url('assets/img/placeholder_oil.png') ?>" alt="Entity Image" class="img-entity rounded shadow-sm mb-3 mb-sm-0 mr-sm-4" onerror="this.src='https://via.placeholder.com/110?text=Oil';">
                                <?php endif; ?>
                                <div class="flex-grow-1">
                                    <div class="mb-2">
                                        <?php if ($rank == 1) : ?>
                                            <span class="badge px-2 py-1 mr-1 text-white shadow-sm" style="background: linear-gradient(to right, #10b981, #059669);"><i class="fas fa-trophy mr-1"></i> TERBAIK</span>
                                        <?php elseif ($rank <= 3) : ?>
                                            <span class="badge px-2 py-1 mr-1 text-white shadow-sm" style="background: linear-gradient(to right, #3b82f6, #2563eb);"><i class="fas fa-star mr-1"></i> REKOMENDASI</span>
                                        <?php endif; ?>

                                        <?php if ($r['minyak_goreng_id'] == $badgeValueId) : ?>
                                            <span class="badge px-2 py-1 mr-1 text-dark shadow-sm" style="background: linear-gradient(to right, #fde047, #eab308);"><i class="fas fa-coins mr-1"></i> VALUE TERBAIK</span>
                                        <?php endif; ?>
                                        
                                        <?php if ($r['minyak_goreng_id'] == $badgeKolesterolId) : ?>
                                            <span class="badge px-2 py-1 mr-1 text-white shadow-sm" style="background: linear-gradient(to right, #06b6d4, #0891b2);"><i class="fas fa-heartbeat mr-1"></i> KOLESTEROL TERENDAH</span>
                                        <?php endif; ?>
                                    </div>

                                    <h4 class="font-weight-bold text-dark mb-1">
                                        <a href="<?= base_url('ranking/detail/' . $r['minyak_goreng_id']) ?>" class="text-dark text-decoration-none"><?= esc($r['detail']['nama_minyak']) ?></a>
                                    </h4>
                                    <span class="badge badge-light border text-muted px-2 py-1 mb-2 font-weight-bold">KODE: <?= esc($r['detail']['kode_minyak']) ?></span>
                                    
                                    <p class="text-muted small mb-3" style="line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                        <?= esc($r['detail']['deskripsi']) ?>
                                    </p>

                                    <div class="row mt-2">
                                        <div class="col-4">
                                            <small class="text-muted d-block"><i class="fas fa-tag mr-1"></i> Harga</small>
                                            <span class="font-weight-bold text-dark">Rp <?= number_format($r['specs'][1] ?? 0, 0, ',', '.') ?></span>
                                        </div>
                                        <div class="col-4 border-left">
                                            <small class="text-muted d-block"><i class="fas fa-tint mr-1"></i> Kejernihan</small>
                                            <span class="font-weight-bold text-dark"><?= esc($r['specs'][2] ?? '-') ?> / 5</span>
                                        </div>
                                        <div class="col-4 border-left">
                                            <small class="text-muted d-block"><i class="fas fa-vial mr-1"></i> Kolesterol</small>
                                            <span class="font-weight-bold text-dark"><?= esc($r['specs'][3] ?? '-') ?> %</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3 col-12 bg-light border-left p-4 d-flex flex-column justify-content-center text-center">
                            <small class="text-muted font-weight-bold text-uppercase mb-1 border-bottom pb-2 d-inline-block mx-auto">Skor Preferensi SAW</small>
                            <div class="text-indigo font-weight-bold my-2" style="font-size: 2.8rem; line-height: 1;">
                                <?= number_format($r['nilai_preferensi'], 4) ?>
                            </div>
                            <div class="progress bg-white shadow-sm mx-auto w-100 mb-3" style="height: 8px; border-radius: 4px;">
                                <div class="progress-bar <?= getBarColor($r['nilai_preferensi']) ?>" role="progressbar" style="width: <?= min($r['nilai_preferensi'] * 100, 100) ?>%"></div>
                            </div>
                            <div>
                                <?= getBadgeNilai($r['nilai_preferensi']) ?>
                            </div>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="card shadow-sm text-center py-5" style="border-radius: 16px; border: 0;">
                <i class="fas fa-search fa-4x text-muted mb-3 opacity-50"></i>
                <h5 class="font-weight-bold text-dark">Data Tidak Ditemukan</h5>
                <p class="text-muted">Tidak ada minyak goreng yang sesuai dengan kriteria filter Anda.</p>
                <div>
                    <a href="<?= base_url('ranking') ?>" class="btn btn-outline-indigo font-weight-bold" style="border-radius: 8px;">Hapus Semua Filter</a>
                </div>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="card shadow-sm text-center py-5 mt-4" style="border-radius: 16px; border: 0;">
            <i class="fas fa-calculator fa-5x text-indigo mb-4 opacity-50"></i>
            <h4 class="font-weight-bold text-dark">Belum Ada Data Ranking</h4>
            <p class="text-muted mb-4">Sistem belum pernah mengeksekusi perhitungan SPK menggunakan metode SAW.<br>Silakan jalankan perhitungan terlebih dahulu untuk melihat hasil.</p>
            <div>
                <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo btn-lg font-weight-bold shadow-sm px-4">
                    <i class="fas fa-rocket mr-2"></i> Jalankan Perhitungan Sekarang
                </a>
            </div>
        </div>
    <?php endif; ?>

</div>
<?= $this->endSection() ?>