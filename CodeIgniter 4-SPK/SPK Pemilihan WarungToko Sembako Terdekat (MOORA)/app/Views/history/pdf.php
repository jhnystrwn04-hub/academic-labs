<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Perhitungan SPK</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #4f46e5; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #4f46e5; text-transform: uppercase; letter-spacing: 1px;}
        .header p { margin: 5px 0 0 0; color: #666; font-size: 11px; }
        .info-table { width: 100%; margin-bottom: 20px; border-collapse: collapse; }
        .info-table td { padding: 5px; font-size: 11px;}
        .info-label { font-weight: bold; width: 150px; background-color: #f8f9fa; border: 1px solid #ddd; padding: 6px; }
        .info-value { border: 1px solid #ddd; padding: 6px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th, .data-table td { border: 1px solid #aaa; padding: 8px; text-align: left; }
        .data-table th { background-color: #4f46e5; color: #fff; text-align: center; font-size: 11px;}
        .data-table td { font-size: 11px; }
        .text-center { text-align: center; }
        .rank-1 { background-color: #fef3c7; font-weight: bold; }
        .rank-2 { background-color: #f8fafc; font-weight: bold; }
        .rank-3 { background-color: #ffedd5; font-weight: bold; }
        .footer { position: fixed; bottom: -20px; left: 0px; right: 0px; height: 30px; border-top: 1px solid #aaa; text-align: right; padding-top: 5px; font-size: 10px; color: #666;}
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Hasil SPK - Metode MOORA</h2>
        <p>Sistem Pendukung Keputusan Pemilihan Toko Sembako Terbaik</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="info-label">Tanggal Perhitungan</td>
            <td class="info-value"><?= date('d F Y, H:i:s', strtotime($history['tanggal_hitung'])) ?> WIB</td>
            <td class="info-label">ID Riwayat</td>
            <td class="info-value">#HST-<?= str_pad($history['id'], 5, '0', STR_PAD_LEFT) ?></td>
        </tr>
        <tr>
            <td class="info-label">Jumlah Alternatif Dinilai</td>
            <td class="info-value"><?= $history['jumlah_alternatif'] ?> Toko</td>
            <td class="info-label">Jumlah Kriteria</td>
            <td class="info-value"><?= $history['jumlah_kriteria'] ?> Kriteria</td>
        </tr>
    </table>

    <h4 style="margin-bottom: 10px; color: #333;">Tabel Perangkingan Akhir</h4>
    
    <table class="data-table">
        <thead>
            <tr>
                <th width="10%">Peringkat</th>
                <th width="15%">Kode Toko</th>
                <th width="45%">Nama Toko Sembako</th>
                <th width="15%">Skor (Yi)</th>
                <th width="15%">Kategori</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ranking as $r): ?>
                <?php
                    $bg = '';
                    if ($r['ranking'] == 1) $bg = 'rank-1';
                    elseif ($r['ranking'] == 2) $bg = 'rank-2';
                    elseif ($r['ranking'] == 3) $bg = 'rank-3';
                    
                    $kategori = 'Kurang Sesuai';
                    if ($r['nilai_preferensi'] > 0.05) $kategori = 'Sangat Rekomen';
                    elseif ($r['nilai_preferensi'] > 0.02) $kategori = 'Direkomendasikan';
                    elseif ($r['nilai_preferensi'] > 0) $kategori = 'Dipertimbangkan';
                ?>
                <tr class="<?= $bg ?>">
                    <td class="text-center"><?= $r['ranking'] ?></td>
                    <td class="text-center"><?= esc($r['kode_toko']) ?></td>
                    <td><?= esc($r['nama_toko']) ?></td>
                    <td class="text-center"><?= number_format($r['nilai_preferensi'], 4) ?></td>
                    <td class="text-center"><?= $kategori ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: <?= date('d F Y H:i') ?> | Dokumen dihasilkan secara otomatis oleh Sistem SPK
    </div>
</body>
</html>
