<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($judul) ? $judul : 'Laporan Data Toko Sepeda' ?></title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; color: #333; }
        .text-center { text-align: center; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 8px 10px; text-align: left; vertical-align: middle; }
        .table th { background-color: #212529; color: #fff; font-weight: bold; text-align: center; }
        .table tr:nth-child(even) { background-color: #f8f9fa; }
        .header-container { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #212529; padding-bottom: 10px; }
        .header-title { font-size: 20px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; color: #212529; }
        .header-subtitle { font-size: 13px; color: #555; }
        .footer { margin-top: 20px; font-size: 10px; color: #777; text-align: right; }
    </style>
</head>
<body>
    <div class="header-container">
        <div class="header-title"><?= isset($judul) ? $judul : 'LAPORAN DATA TOKO SEPEDA' ?></div>
        <div class="header-subtitle">Wilayah Kisaran dan Tanjungbalai</div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">Nama Toko</th>
                <th width="30%">Alamat</th>
                <th width="25%">Deskripsi</th>
                <th width="10%">Latitude</th>
                <th width="10%">Longitude</th>
            </tr>
        </thead>
        <tbody>
            <?php if(!empty($lokasi)): ?>
                <?php $no = 1; foreach ($lokasi as $l) : ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><strong><?= esc($l['nama_lokasi']) ?></strong></td>
                        <td><?= esc($l['alamat_lokasi']) ?></td>
                        <td><?= esc($l['deskripsi']) ?></td>
                        <td style="font-family: monospace; text-align: center;"><?= esc($l['latitude']) ?></td>
                        <td style="font-family: monospace; text-align: center;"><?= esc($l['longitude']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Data lokasi tidak tersedia.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <div class="footer">
        Dicetak pada: <?= date('d M Y H:i') ?> WIB | SIG Toko Sepeda
    </div>
</body>
</html>
