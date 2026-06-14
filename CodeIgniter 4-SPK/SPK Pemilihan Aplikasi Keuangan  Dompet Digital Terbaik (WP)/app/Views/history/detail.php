<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
function getBadgeNilai($nilai) {
    if ($nilai >= 0.16) {
        return '<span class="badge badge-success px-2 py-1 shadow-sm" style="border-radius: 6px;"><i class="fas fa-check-circle mr-1"></i> Sangat Layak</span>';
    } elseif ($nilai >= 0.14) {
        return '<span class="badge badge-info px-2 py-1 shadow-sm" style="border-radius: 6px;"><i class="fas fa-check mr-1"></i> Rekomendasi</span>';
    } else {
        return '<span class="badge badge-secondary px-2 py-1 shadow-sm" style="border-radius: 6px;"><i class="fas fa-minus-circle mr-1"></i> Cukup</span>';
    }
}
?>

<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    
    /* Styling Baris Ranking Spesial */
    .rank-1 { background: linear-gradient(90deg, #fef3c7 0%, #fde68a 100%); border-left: 4px solid #f59e0b; }
    .rank-2 { background: linear-gradient(90deg, #f8fafc 0%, #e2e8f0 100%); border-left: 4px solid #94a3b8; }
    .rank-3 { background: linear-gradient(90deg, #ffedd5 0%, #fed7aa 100%); border-left: 4px solid #b45309; }
</style>

<div class="container-fluid">
    <div class="row">
        
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white py-3 border-bottom-0 d-flex justify-content-between align-items-center">
                    <h5 class="m-0 font-weight-bold text-indigo">Informasi History</h5>
                </div>
                <div class="card-body bg-light" style="border-radius: 0 0 12px 12px;">
                    <ul class="list-group" style="border-radius: 8px;">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Tanggal Dihitung
                            <span class="font-weight-bold text-dark"><?= date('d M Y, H:i', strtotime($history['tanggal_hitung'])) ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Alternatif
                            <span class="badge badge-indigo px-3 py-1" style="font-size: 0.9rem; border-radius: 6px;"><?= $history['jumlah_alternatif'] ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Total Kriteria
                            <span class="badge badge-secondary px-3 py-1" style="font-size: 0.9rem; border-radius: 6px;"><?= $history['jumlah_kriteria'] ?></span>
                        </li>
                    </ul>

                    <div class="mt-4">
                        <a href="<?= base_url('history') ?>" class="btn btn-light border w-100 mb-2" style="border-radius: 8px;"><i class="fas fa-arrow-left"></i> Kembali ke Riwayat</a>
                        <a href="<?= base_url('history/export/'.$history['id']) ?>" target="_blank" class="btn btn-outline-danger w-100 font-weight-bold" style="border-radius: 8px;"><i class="fas fa-file-pdf"></i> Export Detail PDF</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card card-custom h-100">
                <div class="card-header bg-white py-3 border-bottom-0">
                    <h5 class="m-0 font-weight-bold text-dark">Data Hasil Perangkingan Akhir</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="bg-indigo">
                                <tr>
                                    <th width="15%" class="text-center text-white border-0">Ranking</th>
                                    <th width="15%" class="text-white border-0">Kode</th>
                                    <th width="35%" class="text-white border-0">Nama Dompet Digital</th>
                                    <th width="20%" class="text-center text-white border-0">Nilai Preferensi</th>
                                    <th width="15%" class="text-center text-white border-0">Kategori</th>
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
                                            <span style="font-size: 1.5rem; vertical-align: middle;"><?= $medal ?></span>
                                            <span class="badge badge-warning text-dark ml-1" style="border-radius: 50%; font-size: 0.9rem; width: 24px; height: 24px; line-height: 18px;"><?= $r['ranking'] ?></span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary" style="border-radius: 50%; font-size: 0.9rem; width: 28px; height: 28px; line-height: 20px;"><?= $r['ranking'] ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="font-weight-bold text-muted"><?= esc($r['kode_ecommerce']) ?></td>
                                    <td class="font-weight-bold text-dark"><?= esc($r['nama_ecommerce']) ?></td>
                                    <td class="text-center">
                                        <div class="font-weight-bold text-indigo">
                                            <?= number_format($r['nilai_preferensi'], 4) ?>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <?= getBadgeNilai($r['nilai_preferensi']) ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
<?= $this->endSection() ?>

