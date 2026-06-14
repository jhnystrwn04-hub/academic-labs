<style>
    @media print {
        @page { size: landscape; margin: 15mm; }
        .no-print { display: none !important; }
        .sidebar, nav { display: none !important; }
        .main-panel { width: 100% !important; margin: 0 !important; }
        body { font-size: 11px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 5px 8px; }
        th { background: #eee; }
    }
</style>

<div class="card">
    <div class="card-body p-4">
        
        <div class="no-print d-flex justify-content-start mb-4">
            <a href="<?= base_url('Lokasi') ?>" class="btn btn-sm btn-outline-secondary me-2">← Kembali</a>
            <button onclick="window.print()" class="btn btn-sm btn-outline-primary me-2">🖨 Cetak</button>
            <a href="<?= base_url('Lokasi/exportPDF') ?>" class="btn btn-sm btn-outline-danger me-2">↓ PDF</a>
            <a href="<?= base_url('Lokasi/exportExcel') ?>" class="btn btn-sm btn-outline-success">↓ Excel</a>
        </div>

        <div class="text-center mb-4">
            <h3 class="mb-1 font-weight-bold">LAPORAN DATA TOKO BUAH</h3>
            <h5 class="font-weight-normal text-muted mb-2">Wilayah Kisaran dan Tanjungbalai, Sumatera Utara</h5>
            <p class="text-muted mb-0"><small>Dicetak: <?= date('d F Y, H:i') ?> WIB</small></p>
        </div>

        <hr style="border-top: 2px solid #333;" class="mb-4">

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="bg-light">
                    <tr>
                        <th width="30px" class="text-center">No</th>
                        <th>Nama Toko Buah</th>
                        <th>Alamat</th>
                        <th>Jam Buka</th>
                        <th>No Telepon</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach($lokasi as $l): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><strong><?= esc($l['nama_lokasi']) ?></strong></td>
                            <td><?= esc($l['alamat_lokasi']) ?></td>
                            <td><?= esc($l['jam_buka']) ?></td>
                            <td><?= esc($l['no_telepon']) ?></td>
                            <td><?= $l['latitude'] ?></td>
                            <td><?= $l['longitude'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="text-end mt-4">
            <p class="font-weight-bold m-0">Total data: <?= count($lokasi) ?> lokasi Toko Buah</p>
        </div>

    </div>
</div>