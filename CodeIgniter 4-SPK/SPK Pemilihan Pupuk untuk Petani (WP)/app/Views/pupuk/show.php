<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 pb-0">
        <h5 class="font-weight-bold text-indigo">Detail Pupuk</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4 text-center">
                <?php if(!empty($pupuk['gambar'])): ?>
                    <img src="<?= base_url('uploads/pupuk/' . $pupuk['gambar']) ?>" alt="Gambar Pupuk" class="img-fluid rounded shadow-sm">
                <?php else: ?>
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 200px;">
                        <span class="text-muted"><i class="fas fa-image fa-3x mb-2"></i><br>Tidak ada gambar</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="col-md-8">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <tr>
                            <th width="30%">Kode Pupuk</th>
                            <td><?= esc($pupuk['kode_pupuk']) ?></td>
                        </tr>
                        <tr>
                            <th>Nama Pupuk</th>
                            <td><?= esc($pupuk['nama_pupuk']) ?></td>
                        </tr>
                        <tr>
                            <th>Jenis Pupuk</th>
                            <td><?= esc($pupuk['jenis_pupuk']) ?></td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td><?= nl2br(esc($pupuk['deskripsi'])) ?></td>
                        </tr>
                    </table>
                </div>
                <a href="<?= base_url('pupuk') ?>" class="btn btn-light mt-3">Kembali</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
