<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan History SPK SAW</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; padding-bottom: 15px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #4f46e5; text-transform: uppercase; font-size: 18px; }
        .header p { margin: 5px 0 0 0; color: #666; }
        .info-table { width: 100%; margin-bottom: 20px; }
        .info-table td { padding: 5px; }
        .info-table .label { font-weight: bold; width: 150px; color: #555; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data th, table.data td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        table.data th { background-color: #f8fafc; font-weight: bold; color: #333; text-align: center; }
        table.data .text-center { text-align: center; }
        table.data .rank-1 { background-color: #fef3c7; }
        table.data .rank-2 { background-color: #f8fafc; }
        table.data .rank-3 { background-color: #ffedd5; }
        .footer { position: fixed; bottom: -20px; left: 0; right: 0; height: 30px; text-align: right; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 5px;}
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Hasil Sistem Pendukung Keputusan</h2>
        <p>Aplikasi Pemilihan Minyak Goreng Terbaik Metode SAW</p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">ID Riwayat Perhitungan</td>
            <td>: #<?= esc($history['id']) ?></td>
            <td class="label">Total Alternatif Dinilai</td>
            <td>: <?= esc($history['jumlah_alternatif']) ?> Merek</td>
        </tr>
        <tr>
            <td class="label">Tanggal Eksekusi</td>
            <td>: <?= date('d F Y, H:i', strtotime($history['tanggal_hitung'])) ?> WIB</td>
            <td class="label">Metode Evaluasi</td>
            <td>: <?= esc($metode) ?></td>
        </tr>
    </table>

    <h3 style="margin-bottom: 5px; color: #4f46e5; border-bottom: 1px solid #eee; padding-bottom: 5px;">Tabel Hasil Akhir Pemeringkatan</h3>
    
    <table class="data">
        <thead>
            <tr>
                <th width="40">Peringkat</th>
                <th width="80">Kode</th>
                <th>Nama Produk (Alternatif)</th>
                <th width="100">Nilai Preferensi (V)</th>
                <th width="100">Rekomendasi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ranking as $row) : ?>
                <?php
                    $bg = '';
                    if ($row['ranking'] == 1) $bg = 'rank-1';
                    elseif ($row['ranking'] == 2) $bg = 'rank-2';
                    elseif ($row['ranking'] == 3) $bg = 'rank-3';
                    
                    $kategori = 'Tidak Layak';
                    if ($row['nilai_preferensi'] >= 0.8) $kategori = 'Sangat Layak';
                    elseif ($row['nilai_preferensi'] >= 0.6) $kategori = 'Layak';
                    elseif ($row['nilai_preferensi'] >= 0.4) $kategori = 'Dipertimbangkan';
                ?>
                <tr class="<?= $bg ?>">
                    <td class="text-center" style="font-weight: bold; font-size: 14px;">#<?= $row['ranking'] ?></td>
                    <td class="text-center"><?= esc($row['kode_minyak']) ?></td>
                    <td style="font-weight: bold;"><?= esc($row['nama_minyak']) ?></td>
                    <td class="text-center" style="font-weight: bold; color: #4f46e5;"><?= number_format($row['nilai_preferensi'], 4) ?></td>
                    <td class="text-center"><?= $kategori ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Dicetak oleh Sistem pada: <?= date('d/m/Y H:i:s') ?> | Dokumen Resmi SPK
    </div>

</body>
</html>