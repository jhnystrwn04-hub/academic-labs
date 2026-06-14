<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-4 align-items-center">
    <div class="col-md-7">
        <?php if ($history): ?>
            <div class="card border-0 shadow-sm bg-indigo text-white" style="border-radius: 12px;">
                <div class="card-body d-flex align-items-center py-3">
                    <div class="mr-3 bg-white text-indigo p-3" style="border-radius: 12px;">
                        <i class="fa fa-trophy fa-2x"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-bold mb-1">Hasil Perangkingan Metode WP</h5>
                        <p class="mb-0 text-white-50 small">
                            Kalkulasi terakhir: <?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?> 
                            &bull; <?= $history['jumlah_alternatif'] ?> Alternatif
                        </p>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <h4 class="font-weight-bold text-dark mb-0">Ranking Pupuk</h4>
        <?php endif; ?>
    </div>
    <div class="col-md-5 text-right">
        <?php if ($history): ?>
            <a href="<?= base_url('ranking/export-pdf') ?>" class="btn btn-outline-danger shadow-sm mr-2 font-weight-bold" style="border-radius: 8px;">
                <i class="fa fa-file-pdf mr-1"></i> Export PDF
            </a>
            <a href="<?= base_url('ranking/export-excel') ?>" class="btn btn-outline-success shadow-sm font-weight-bold" style="border-radius: 8px;">
                <i class="fa fa-file-excel mr-1"></i> Export Excel
            </a>
        <?php else: ?>
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo shadow-sm font-weight-bold" style="border-radius: 8px;">
                <i class="fa fa-calculator mr-1"></i> Jalankan Perhitungan Baru
            </a>
        <?php endif; ?>
    </div>
</div>

<?php if (session()->getFlashdata('success')) : ?>
    <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;"><?= session()->getFlashdata('success') ?></div>
<?php endif; ?>

<?php if ($history): ?>
<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
    <div class="card-header bg-white border-bottom-0 pt-3 pb-0">
        <a data-toggle="collapse" href="#collapseFilter" role="button" aria-expanded="false" aria-controls="collapseFilter" class="text-indigo font-weight-bold text-decoration-none">
            <i class="fa fa-filter mr-1"></i> Filter & Urutkan Data <i class="fa fa-chevron-down ml-1" style="font-size: 0.8rem;"></i>
        </a>
    </div>
    <div class="collapse <?= (!empty($filter_jenis) || $sort_by != 'ranking') ? 'show' : '' ?>" id="collapseFilter">
        <div class="card-body pt-2">
            <form action="<?= base_url('ranking') ?>" method="get">
                <div class="row">
                    <div class="col-md-5 form-group mb-0">
                        <label class="small text-muted font-weight-bold">Jenis Pupuk (Kategori)</label>
                        <div class="d-flex flex-wrap">
                            <?php foreach ($list_jenis as $j): ?>
                                <div class="custom-control custom-checkbox mr-3 mb-2">
                                    <input type="checkbox" class="custom-control-input" id="jenis_<?= md5($j['jenis_pupuk']) ?>" name="jenis[]" value="<?= esc($j['jenis_pupuk']) ?>" <?= in_array($j['jenis_pupuk'], $filter_jenis) ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="jenis_<?= md5($j['jenis_pupuk']) ?>"><?= esc($j['jenis_pupuk']) ?></label>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-4 form-group mb-0">
                        <label class="small text-muted font-weight-bold">Urutkan Berdasarkan</label>
                        <select name="sort_by" class="form-control border-0 bg-light shadow-sm" style="border-radius: 8px;">
                            <option value="ranking" <?= $sort_by == 'ranking' ? 'selected' : '' ?>>🏆 Ranking WP (Tertinggi ke Terendah)</option>
                            <option value="nilai_terendah" <?= $sort_by == 'nilai_terendah' ? 'selected' : '' ?>>📉 Nilai Preferensi Terendah</option>
                            <option value="nama_asc" <?= $sort_by == 'nama_asc' ? 'selected' : '' ?>>🔤 Nama (A - Z)</option>
                        </select>
                    </div>
                    <div class="col-md-3 form-group mb-0 d-flex align-items-end justify-content-end">
                        <a href="<?= base_url('ranking') ?>" class="btn btn-light mr-2" style="border-radius: 8px;">Reset</a>
                        <button type="submit" class="btn btn-indigo" style="border-radius: 8px;">Terapkan Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<p class="text-muted small font-weight-bold mb-3"><i class="fa fa-list mr-1"></i> Menampilkan <?= $total_data ?> entitas pupuk sesuai filter.</p>

<?php if (empty($ranking)): ?>
    <div class="card border-0 shadow-sm py-5 text-center" style="border-radius: 12px;">
        <i class="fa fa-box-open fa-3x text-muted mb-3 opacity-50"></i>
        <h5 class="text-muted">Tidak ada data pupuk yang sesuai dengan filter.</h5>
        <a href="<?= base_url('ranking') ?>" class="text-indigo mt-2">Reset Filter</a>
    </div>
<?php else: ?>
    
    <?php foreach ($ranking as $item): 
        $rankNum = $item['ranking'];
        $pupukId = $item['pupuk_id'];
        $valV    = (float)$item['nilai_preferensi'];
        
        // --- LOGIKA VISUAL KARTU RANKING ---
        $rankBg = "background: #f1f5f9;";
        $rankColor = "#64748b";
        if ($rankNum == 1) {
            $rankBg = "background: linear-gradient(135deg, #dcfce7, #bbf7d0);";
            $rankColor = "#15803d";
        } elseif ($rankNum == 2) {
            $rankBg = "background: linear-gradient(135deg, #f8fafc, #e2e8f0);";
            $rankColor = "#334155";
        } elseif ($rankNum == 3) {
            $rankBg = "background: linear-gradient(135deg, #ffedd5, #fed7aa);";
            $rankColor = "#78350f";
        }

        // --- PROGRESS BAR SCORE KANAN ---
        // (Visual multiplier agar bar terlihat proporsional)
        $pctV = min($valV * 100 * 2, 100); 
        $barColor = $valV > 0.13 ? 'bg-success' : ($valV > 0.10 ? 'bg-primary' : ($valV > 0.08 ? 'bg-warning' : 'bg-secondary'));
        $catBadge = $valV > 0.13 ? '<span class="badge badge-success px-2 py-1">Sangat Direkomendasikan</span>' : ($valV > 0.10 ? '<span class="badge badge-primary px-2 py-1">Direkomendasikan</span>' : '<span class="badge badge-secondary px-2 py-1">Biasa</span>');
    ?>
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden; transition: transform 0.2s;">
        <div class="row flex-column flex-md-row h-100 m-0">
            
            <div class="col-auto d-flex align-items-center justify-content-center py-3 py-md-0" style="min-width: 130px; <?= $rankBg ?>">
                <div class="text-center">
                    <small class="d-block font-weight-bold" style="color: <?= $rankColor ?>; letter-spacing: 2px;">RANK</small>
                    <span style="font-size: 3.5rem; font-weight: 900; line-height: 1; color: <?= $rankColor ?>;">#<?= $rankNum ?></span>
                </div>
            </div>

            <div class="col p-4 bg-white position-relative">
                <div class="d-flex align-items-start flex-column flex-sm-row">
                    <div class="mr-sm-4 mb-3 mb-sm-0 text-center bg-light d-flex align-items-center justify-content-center shadow-sm" style="width: 110px; height: 110px; border-radius: 12px; flex-shrink: 0; overflow: hidden;">
                        <?php if(!empty($item['gambar'])): ?>
                            <img src="<?= base_url('uploads/pupuk/' . $item['gambar']) ?>" alt="Gambar" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fa fa-seedling fa-3x text-indigo opacity-50"></i>
                        <?php endif; ?>
                    </div>

                    <div class="flex-grow-1">
                        
                        <div class="mb-2">
                            <?php if ($rankNum == 1): ?>
                                <span class="badge text-white px-2 py-1 mr-1 shadow-sm" style="background: linear-gradient(to right, #10b981, #059669);"><i class="fa fa-crown"></i> TERBAIK KESELURUHAN</span>
                            <?php elseif ($rankNum <= 3): ?>
                                <span class="badge text-white px-2 py-1 mr-1 shadow-sm" style="background: linear-gradient(to right, #3b82f6, #2563eb);"><i class="fa fa-star"></i> SANGAT DIREKOMENDASIKAN</span>
                            <?php endif; ?>
                            
                            <?php if ($pupukId == $badges['value_id'] && $rankNum != 1): ?>
                                <span class="badge text-dark px-2 py-1 mr-1 shadow-sm" style="background: linear-gradient(to right, #fde047, #facc15);"><i class="fa fa-gem"></i> VALUE TERBAIK</span>
                            <?php endif; ?>

                            <?php if ($pupukId == $badges['produksi_id']): ?>
                                <span class="badge text-white px-2 py-1 mr-1 shadow-sm" style="background: linear-gradient(to right, #06b6d4, #0891b2);"><i class="fa fa-boxes"></i> PRODUKSI TERTINGGI</span>
                            <?php endif; ?>

                            <?php if ($pupukId == $badges['panen_id']): ?>
                                <span class="badge text-dark px-2 py-1 mr-1 shadow-sm" style="background: linear-gradient(to right, #a3e635, #65a30d);"><i class="fa fa-bolt"></i> PANEN TERCEPAT</span>
                            <?php endif; ?>
                        </div>

                        <h4 class="font-weight-bold text-dark mb-1">
                            <span class="badge badge-indigo mr-1 align-top" style="font-size: 0.8rem;"><?= esc($item['jenis_pupuk']) ?></span>
                            <?= esc($item['nama_pupuk']) ?>
                        </h4>
                        
                        <div class="text-muted small mb-3">
                            <i class="fa fa-barcode mr-1"></i> Kode: <strong><?= esc($item['kode_pupuk']) ?></strong> &bull; 
                            <i class="fa fa-info-circle mr-1 ml-2"></i> <?= esc($item['deskripsi']) ?: 'Tidak ada deskripsi tambahan.' ?>
                        </div>

                        <a href="<?= base_url('pupuk/detail/'.$pupukId) ?>" class="btn btn-outline-indigo btn-sm mt-1" style="border-radius: 6px;">Lihat Detail Spesifikasi</a>
                    </div>
                </div>
            </div>

            <div class="col-auto p-4 d-flex flex-column justify-content-center align-items-center bg-light text-center" style="min-width: 250px; border-left: 1px solid #e2e8f0;">
                <span class="text-muted font-weight-bold" style="font-size: 0.75rem; letter-spacing: 1px;">SKOR PREFERENSI (WP)</span>
                <div class="font-weight-bold text-indigo my-1" style="font-size: 2.8rem; line-height: 1.1;">
                    <?= number_format($valV, 4) ?>
                </div>
                
                <div class="progress w-100 mb-2 shadow-sm" style="height: 8px; border-radius: 4px;">
                    <div class="progress-bar <?= $barColor ?>" style="width: <?= $pctV ?>%"></div>
                </div>
                
                <?= $catBadge ?>
            </div>

        </div>
    </div>
    <?php endforeach; ?>

<?php endif; ?>

<?php else: ?>
    <div class="card border-0 shadow-sm py-5 text-center mt-4" style="border-radius: 12px;">
        <div class="card-body">
            <i class="fa fa-chart-bar fa-4x text-indigo mb-3 opacity-50"></i>
            <h4 class="font-weight-bold text-dark">Belum Ada Data Ranking</h4>
            <p class="text-muted mb-4">Anda belum pernah menjalankan proses perhitungan Sistem Pendukung Keputusan.</p>
            <a href="<?= base_url('perhitungan') ?>" class="btn btn-indigo btn-lg font-weight-bold shadow-sm" style="border-radius: 8px;">
                <i class="fa fa-calculator mr-2"></i> Jalankan Perhitungan Sekarang
            </a>
        </div>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>