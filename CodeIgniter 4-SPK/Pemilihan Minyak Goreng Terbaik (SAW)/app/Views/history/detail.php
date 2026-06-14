<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
function getBadgeNilai($nilai) {
    if ($nilai >= 0.8) return '<span class="badge badge-success px-2 py-1">Sangat Layak</span>';
    if ($nilai >= 0.6) return '<span class="badge badge-primary px-2 py-1">Layak</span>';
    if ($nilai >= 0.4) return '<span class="badge badge-warning px-2 py-1">Dipertimbangkan</span>';
    return '<span class="badge badge-secondary px-2 py-1">Tidak Layak</span>';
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
    .card-custom { border-radius: 12px; border: 0; }
    .rank-1 { background: linear-gradient(to right, #fef3c7, #fde68a) !important; border-left: 4px solid #f59e0b !important; }
    .rank-2 { background: linear-gradient(to right, #f8fafc, #e2e8f0) !important; border-left: 4px solid #94a3b8 !important; }
    .rank-3 { background: linear-gradient(to right, #ffedd5, #fed7aa) !important; border-left: 4px solid #b45309 !important; }
</style>

<div class="container-fluid py-4">
    <div class="card card-custom shadow-sm mb-4 bg-indigo text-white">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h5 class="m-0 font-weight-bold">Detail Riwayat: Metode SAW</h5>
                <small class="opacity-75"><i class="far fa-clock mr-1"></i> Dieksekusi pada: <?= date('d F Y, H:i:s', strtotime($history['tanggal_hitung'])) ?></small>
            </div>
            <div class="text-right">
                <span class="badge bg-white text-indigo px-3 py-2 mr-2" style="border-radius: 8px;">Alternatif: <?= esc($history['jumlah_alternatif']) ?></span>
                <span class="badge bg-white text-indigo px-3 py-2 mr-3" style="border-radius: 8px;">Kriteria: <?= esc($history['jumlah_kriteria']) ?></span>
                <a href="<?= base_url('history/export/' . $history['id']) ?>" target="_blank" class="btn btn-danger font-weight-bold shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-file-pdf mr-1"></i> Export PDF
                </a>
            </div>
        </div>
    </div>

    <div class="card card-custom shadow-sm mb-4">
        <div class="card-header bg-white py-3 border-0">
            <h5 class="m-0 font-weight-bold text-dark">Laporan Rekaman Peringkat</h5>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead class="bg-light text-muted small">
                    <tr>
                        <th width="120" class="text-center font-weight-bold">RANKING</th>
                        <th width="150" class="text-left">KODE</th>
                        <th class="text-left">NAMA MINYAK GORENG</th>
                        <th width="250" class="text-left">SKOR PREFERENSI (V)</th>
                        <th width="150" class="text-center">KATEGORI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $row) : ?>
                        <?php
                            $rankClass = '';
                            if ($row['ranking'] == 1) $rankClass = 'rank-1';
                            elseif ($row['ranking'] == 2) $rankClass = 'rank-2';
                            elseif ($row['ranking'] == 3) $rankClass = 'rank-3';
                        ?>
                        <tr class="<?= $rankClass ?> border-bottom">
                            <td class="text-center align-middle">
                                <?php if ($row['ranking'] == 1) : ?>
                                    <span style="font-size:1.8rem;">🥇</span>
                                    <span class="badge badge-warning px-2 py-1 ml-1 text-dark" style="border-radius:50%;">1</span>
                                <?php elseif ($row['ranking'] == 2) : ?>
                                    <span style="font-size:1.8rem;">🥈</span>
                                    <span class="badge px-2 py-1 ml-1 text-dark" style="background-color:#cbd5e1; border-radius:50%;">2</span>
                                <?php elseif ($row['ranking'] == 3) : ?>
                                    <span style="font-size:1.8rem;">🥉</span>
                                    <span class="badge px-2 py-1 ml-1 text-white" style="background-color:#d97706; border-radius:50%;">3</span>
                                <?php else : ?>
                                    <span class="badge badge-light border px-3 py-2 text-muted" style="border-radius:8px;"><?= $row['ranking'] ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="align-middle">
                                <span class="badge badge-light border px-2 py-1 font-weight-bold text-muted"><?= esc($row['kode_minyak']) ?></span>
                            </td>
                            <td class="align-middle font-weight-bold text-dark" style="font-size: 1.1rem;">
                                <?= esc($row['nama_minyak']) ?>
                            </td>
                            <td class="align-middle pr-4">
                                <div class="font-weight-bold text-indigo mb-1" style="font-size: 1.25rem;">
                                    <?= number_format($row['nilai_preferensi'], 4) ?>
                                </div>
                                <div class="progress bg-light" style="height: 6px; border-radius: 3px;">
                                    <div class="progress-bar <?= getBarColor($row['nilai_preferensi']) ?>" role="progressbar" style="width: <?= min($row['nilai_preferensi'] * 100, 100) ?>%"></div>
                                </div>
                            </td>
                            <td class="align-middle text-center">
                                <?= getBadgeNilai($row['nilai_preferensi']) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="text-center mb-4">
        <a href="<?= base_url('history') ?>" class="btn btn-light font-weight-bold text-muted px-4 py-2 shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar History
        </a>
    </div>
</div>
<?= $this->endSection() ?>