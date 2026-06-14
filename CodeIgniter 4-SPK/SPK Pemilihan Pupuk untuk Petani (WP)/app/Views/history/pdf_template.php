<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SPK Pupuk</title>
    <style>
        body { font-family: sans-serif; color: #333; font-size: 12px; }
        .header { text-align: center; border-bottom: 2px solid #4f46e5; margin-bottom: 20px; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #4f46e5; }
        .info-box { width: 100%; margin-bottom: 20px; }
        .info-box td { padding: 5px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #ddd; padding: 8px; text-align: center; }
        table.data th { background-color: #4f46e5; color: white; }
        .text-left { text-align: left !important; }
        .rank-1 { background-color: #fef3c7; font-weight: bold; }
        .rank-2 { background-color: #f8fafc; font-weight: bold; }
        .rank-3 { background-color: #ffedd5; font-weight: bold; }
    </style>
</head>
<body>

    <div class="header">
        <h2>LAPORAN HASIL SISTEM PENDUKUNG KEPUTUSAN</h2>
        <p style="margin: 5px 0 0 0;">Pemilihan Pupuk Terbaik Tanaman Padi (Metode Weighted Product)</p>
    </div>

    <table class="info-box">
        <tr>
            <td width="20%"><strong>ID Riwayat</strong></td>
            <td width="30%">: #<?= $history['id'] ?></td>
            <td width="20%"><strong>Jumlah Alternatif</strong></td>
            <td width="30%">: <?= $history['jumlah_alternatif'] ?> Pupuk</td>
        </tr>
        <tr>
            <td><strong>Waktu Kalkulasi</strong></td>
            <td>: <?= date('d F Y, H:i:s', strtotime($history['tanggal_hitung'])) ?></td>
            <td><strong>Jumlah Kriteria</strong></td>
            <td>: <?= $history['jumlah_kriteria'] ?> Kriteria</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th width="10%">Rank</th>
                <th width="20%">Kode Pupuk</th>
                <th width="45%" class="text-left">Nama Pupuk</th>
                <th width="25%">Nilai Preferensi (V)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ranking as $r): 
                $class = '';
                if ($r['ranking'] == 1) $class = 'rank-1';
                if ($r['ranking'] == 2) $class = 'rank-2';
                if ($r['ranking'] == 3) $class = 'rank-3';
            ?>
            <tr class="<?= $class ?>">
                <td><?= $r['ranking'] ?></td>
                <td><?= $r['kode_pupuk'] ?></td>
                <td class="text-left"><?= $r['nama_pupuk'] ?></td>
                <td><?= number_format($r['nilai_preferensi'], 6) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 30px; text-align: right;">
        <p>Tanjung Balai, <?= date('d F Y') ?></p>
        <br><br><br>
        <p>_______________________</p>
    </div>

</body>
</html>