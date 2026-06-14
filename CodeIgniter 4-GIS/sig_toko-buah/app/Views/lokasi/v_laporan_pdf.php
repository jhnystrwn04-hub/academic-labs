<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($judul) ? $judul : 'Laporan Data Toko Buah' ?></title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #333; }
        .text-center { text-align: center; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; vertical-align: middle; }
        .table th { background-color: #1a9e5c; color: #fff; font-weight: bold; text-align: center; }
        .table tr:nth-child(even) { background-color: #f0fdf4; }
        .header-container { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #1a9e5c; padding-bottom: 10px; }
        .header-title { font-size: 20px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; color: #1a9e5c; }
        .header-subtitle { font-size: 13px; color: #555; }
        .footer { margin-top: 20px; font-size: 10px; color: #777; text-align: right; }
    </style>
</head>
<body>
    <div class="header-container">
        <div class="header-title"><?= isset($judul) ? $judul : 'Laporan Data Toko Buah' ?></div>
        <div class="header-subtitle">Sistem Informasi Geografis Pemetaan Lokasi - Kisaran & Tanjungbalai</div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Toko Buah</th>
                <th width="35%">Alamat</th>
                <th width="15%">Kontak / Jam</th>
                <th width="10%">Latitude</th>
                <th width="15%">Longitude</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($lokasi as $l) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><strong><?= esc($l['nama_lokasi']) ?></strong></td>
                    <td><?= esc($l['alamat_lokasi']) ?></td>
                    <td>
                        Tel: <?= esc($l['no_telepon']) ?><br>
                        Jam: <?= esc($l['jam_buka']) ?>
                    </td>
                    <td style="font-family: monospace; text-align: center;"><?= esc($l['latitude']) ?></td>
                    <td style="font-family: monospace; text-align: center;"><?= esc($l['longitude']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    
    <div class="footer">
        Dicetak pada: <?= date('d M Y H:i') ?> WIB | SIG Toko Buah
    </div>
</body>
</html>
