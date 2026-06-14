<div class="card">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="card-title m-0">Data Toko Buah — Kisaran & Tanjungbalai</h4>
            <?php if (session('role') == 'admin'): ?>
                <div>
                    <a href="<?= base_url('Lokasi/laporan') ?>" class="btn btn-sm btn-outline-primary"><i class="mdi mdi-printer"></i> Cetak</a>
                    <a href="<?= base_url('Lokasi/exportPDF') ?>" class="btn btn-sm btn-outline-danger"><i class="mdi mdi-file-pdf"></i> PDF</a>
                    <a href="<?= base_url('Lokasi/exportExcel') ?>" class="btn btn-sm btn-outline-success"><i class="mdi mdi-file-excel"></i> Excel</a>
                </div>
            <?php endif; ?>
        </div>

        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success"><?= session()->getFlashdata('pesan') ?></div>
        <?php endif; ?>

        <form action="" method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Cari nama toko atau alamat..." value="<?= esc($search) ?>">
                <button type="submit" class="btn btn-gradient-primary">Cari</button>
                <a href="<?= base_url('Lokasi') ?>" class="btn btn-light">Reset</a>
            </div>
        </form>

        <?php if (!empty($search)): ?>
            <p class="text-muted">Hasil pencarian: <strong><?= esc($search) ?></strong></p>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="bg-light">
                    <tr>
                        <th width="40px">No</th>
                        <th style="max-width: 150px;">Nama Toko</th>
                        <th style="max-width: 200px;">Alamat</th>
                        <th>Jam Buka</th>
                        <th>No Telepon</th>
                        <th>Koordinat</th>
                        <th class="text-center">Foto</th>
                        <th width="120px" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1 + (10 * ($pager->getCurrentPage() - 1));
                    foreach ($lokasi as $l): 
                    ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td style="max-width: 150px; white-space: normal; line-height: 1.4;"><strong><?= esc($l['nama_lokasi']) ?></strong></td>
                            <td style="max-width: 200px; white-space: normal; line-height: 1.4;"><?= esc($l['alamat_lokasi']) ?></td>
                            <td><?= esc($l['jam_buka']) ?></td>
                            <td><?= esc($l['no_telepon']) ?></td>
                            <td style="line-height: 1.2;">
                                <small class="text-muted d-block">Lat: <?= $l['latitude'] ?></small>
                                <small class="text-muted d-block">Lng: <?= $l['longitude'] ?></small>
                            </td>
                            <td class="text-center">
                                <?php if (!empty($l['foto_lokasi']) && file_exists('foto/' . $l['foto_lokasi'])): ?>
                                    <img src="<?= base_url('foto/' . $l['foto_lokasi']) ?>" style="border-radius: 8px; width: 60px; height: 60px; object-fit: cover;" alt="Foto">
                                <?php else: ?>
                                    <div class="bg-light d-flex justify-content-center align-items-center mx-auto text-muted" style="border-radius: 8px; width: 60px; height: 60px;">
                                        <i class="mdi mdi-image-off" style="font-size: 20px;"></i>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <a href="<?= base_url('Lokasi/detail/' . $l['id_lokasi']) ?>" class="btn btn-sm btn-outline-info p-2" title="Detail"><i class="mdi mdi-eye" style="font-size: 16px;"></i></a>
                                    <?php if (session('role') == 'admin'): ?>
                                        <a href="<?= base_url('Lokasi/edit/' . $l['id_lokasi']) ?>" class="btn btn-sm btn-outline-warning p-2" title="Ubah"><i class="mdi mdi-pencil" style="font-size: 16px;"></i></a>
                                        <a href="<?= base_url('Lokasi/hapus/' . $l['id_lokasi']) ?>" class="btn btn-sm btn-outline-danger p-2" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"><i class="mdi mdi-delete" style="font-size: 16px;"></i></a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($lokasi)): ?>
                        <tr>
                            <td colspan="8" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="text-muted">
                Menampilkan <?= count($lokasi) ?> data
            </div>
            <div>
                <?= $pager->links('default', 'bootstrap_pagination') ?>
            </div>
        </div>
    </div>
</div>