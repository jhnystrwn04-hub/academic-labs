<?php
// Deteksi mode cetak PDF dari Dompdf (variabel dari controller)
$isPrintMode = isset($is_print) && $is_print;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Toko Sepeda</title>
    <?php if(!$isPrintMode): ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?php endif; ?>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .table-laporan { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .table-laporan th, .table-laporan td { border: 1px solid #333; padding: 8px; text-align: left; }
        .table-laporan th { background-color: #f2f2f2; text-align: center; }
        .text-center { text-align: center; }
        .header-laporan { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        
        @media print {
            @page { size: landscape; margin: 15mm; }
            .no-print { display: none !important; }
            body { margin: 0; padding: 0; }
        }
    </style>
</head>
<body>

    <?php if(!$isPrintMode): ?>
    <div class="no-print mb-4" style="text-align: left; margin: 20px;">
        <a href="<?= base_url('Lokasi') ?>" class="btn btn-secondary btn-sm">← Kembali</a>
        <button onclick="window.print()" class="btn btn-primary btn-sm ms-2">🖨 Cetak</button>
        <a href="<?= base_url('Lokasi/exportPDF') ?>" class="btn btn-danger btn-sm ms-2">↓ PDF</a>
        <a href="<?= base_url('Lokasi/exportExcel') ?>" class="btn btn-success btn-sm ms-2">↓ Excel</a>
        <hr>
    </div>
    <?php endif; ?>

    <div class="header-laporan">
        <h2 style="margin: 0;">LAPORAN DATA TOKO SEPEDA</h2>
        <p style="margin: 5px 0;">Wilayah: Kisaran & Tanjungbalai, Sumatera Utara</p>
        <small>Tanggal Cetak: <?= date('d M Y') ?></small>
    </div>

    <table class="table-laporan">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Nama Toko Sepeda</th>
                <th width="30%">Alamat</th>
                <th width="25%">Deskripsi</th>
                <th width="12%">Latitude</th>
                <th width="13%">Longitude</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach($lokasi as $row): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td><strong><?= $row['nama_lokasi'] ?></strong></td>
                <td><?= $row['alamat_lokasi'] ?></td>
                <td><?= $row['deskripsi'] ?></td>
                <td><?= $row['latitude'] ?></td>
                <td><?= $row['longitude'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div style="margin-top: 15px; font-weight: bold;">
        Total: <?= count($lokasi) ?> data
    </div>

</body>
</html>