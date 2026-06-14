<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= isset($judul) ? $judul : 'Cetak Data Lokasi' ?></title>
    <style>
        @media print {
            @page { size: landscape; margin: 1cm; }
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .no-print { display: none; }
        }
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
        .text-center { text-align: center; }
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        .table th { background-color: #f8f9fa; font-weight: bold; }
        .table tr:nth-child(even) { background-color: #f9f9f9; }
        .header-title { font-size: 18px; font-weight: bold; margin-bottom: 5px; text-transform: uppercase; }
        .header-subtitle { font-size: 12px; color: #666; margin-bottom: 20px; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <div class="header-title">Laporan Data Lokasi Madrasah/MIS</div>
        <div class="header-subtitle">Sistem Informasi Geografis Pemetaan Lokasi</div>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th width="5%" class="text-center">No</th>
                <th width="25%">Nama Lokasi</th>
                <th width="40%">Alamat</th>
                <th width="15%">Latitude</th>
                <th width="15%">Longitude</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($lokasi as $l) : ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= esc($l['nama_lokasi']) ?></td>
                    <td><?= esc($l['alamat_lokasi']) ?></td>
                    <td><?= esc($l['latitude']) ?></td>
                    <td><?= esc($l['longitude']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
