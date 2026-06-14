<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan History SPK</title>
    <style>
        body { font-family: Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #0ba360; padding-bottom: 10px; }
        .header h2 { margin: 0; color: #0ba360; font-size: 20px; text-transform: uppercase;}
        .header p { margin: 5px 0 0; color: #666; font-size: 12px; }
        
        .info-box { width: 100%; margin-bottom: 20px; }
        .info-box td { padding: 5px; }
        
        table.data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table.data-table th, table.data-table td { border: 1px solid #ddd; padding: 10px 8px; text-align: left; }
        table.data-table th { background-color: #f8f9fa; font-weight: bold; color: #0ba360; text-align: center; }
        
        .text-center { text-align: center; }
        .font-bold { font-weight: bold; }
        .rank-1 { background-color: #fffbeb; } /* Light yellow */
        .rank-2 { background-color: #f8fafc; } /* Light gray */
        .rank-3 { background-color: #fff7ed; } /* Light orange */
        
        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #999; border-top: 1px solid #eee; padding-top: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h2>Laporan Hasil SPK Pemilihan Fasilitas Kesehatan</h2>
        <p>Sistem Pendukung Keputusan Metode Weighted Product (WP)</p>
    </div>

    <table class="info-box">
        <tr>
            <td width="20%" class="font-bold">ID History</td>
            <td width="30%">: #<?= $history['id'] ?></td>
            <td width="20%" class="font-bold">Total Kriteria</td>
            <td width="30%">: <?= $history['jumlah_kriteria'] ?></td>
        </tr>
        <tr>
            <td class="font-bold">Tanggal Hitung</td>
            <td>: <?= date('d M Y, H:i:s', strtotime($history['tanggal_hitung'])) ?></td>
            <td class="font-bold">Total Alternatif</td>
            <td>: <?= $history['jumlah_alternatif'] ?></td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th width="10%">Peringkat</th>
                <th width="15%">Kode</th>
                <th width="45%">Nama Fasilitas Kesehatan</th>
                <th width="30%">Skor Preferensi Akhir (V)</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ranking as $rank): ?>
                <?php 
                    $r = $rank['ranking'];
                    $class = ($r == 1) ? 'rank-1' : (($r == 2) ? 'rank-2' : (($r == 3) ? 'rank-3' : ''));
                ?>
                <tr class="<?= $class ?>">
                    <td class="text-center font-bold">#<?= $r ?></td>
                    <td class="text-center"><?= esc($rank['kode_faskes']) ?></td>
                    <td class="font-bold"><?= esc($rank['nama_faskes']) ?></td>
                    <td class="text-center font-bold"><?= number_format($rank['nilai_preferensi'], 6) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada <?= date('d M Y H:i:s') ?> secara otomatis oleh Sistem SPK
    </div>

</body>
</html>