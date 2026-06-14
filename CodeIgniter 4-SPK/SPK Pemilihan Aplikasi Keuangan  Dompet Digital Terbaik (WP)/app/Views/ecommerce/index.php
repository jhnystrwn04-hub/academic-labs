<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .btn-indigo { background-color: #4f46e5; color: white; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: none; }
</style>

<div class="container-fluid">
    <div class="card card-custom shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="m-0 font-weight-bold text-indigo">Manajemen Data Dompet Digital</h5>
            <a href="<?= base_url('ecommerce/create') ?>" class="btn btn-indigo btn-sm" style="border-radius: 8px;">
                <i class="fas fa-plus"></i> Tambah Dompet Digital
            </a>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <form action="" method="get" class="mb-3">
                <div class="input-group" style="max-width: 300px;">
                    <input type="text" name="q" class="form-control" placeholder="Cari data..." value="<?= esc($keyword) ?>" style="border-radius: 8px 0 0 8px;">
                    <div class="input-group-append">
                        <button class="btn btn-outline-secondary" type="submit" style="border-radius: 0 8px 8px 0;"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>

            <p class="text-muted small">Menampilkan data dari total <?= $totalData ?> data.</p>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="20%">Nama</th>
                            <th width="20%">Website</th>
                            <th width="25%">STATUS PENILAIAN</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (10 * ($pager->getCurrentPage('ecommerce') - 1)); ?>
                        <?php foreach($ecommerceList as $row): ?>
                            <?php 
                                $pct = $totalKriteria > 0 ? round($row['jumlah_terisi'] / $totalKriteria * 100) : 0;
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge badge-light border"><?= esc($row['kode_ecommerce']) ?></span></td>
                                <td class="font-weight-bold"><?= esc($row['nama_ecommerce']) ?></td>
                                <td><a href="<?= esc($row['url_website']) ?>" target="_blank" class="text-indigo"><?= esc($row['url_website']) ?></a></td>
                                <td>
                                    <div style="min-width: 160px;">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="font-weight-bold text-dark"><?= $row['jumlah_terisi'] ?>/<?= $totalKriteria ?> Kriteria</small>
                                            <small class="font-weight-bold <?= ($pct == 100) ? 'text-success' : (($pct > 0) ? 'text-warning' : 'text-danger') ?>">
                                                <?= $pct ?>%
                                            </small>
                                        </div>
                                        <div class="progress shadow-sm" style="height: 8px; border-radius: 4px;">
                                            <div class="progress-bar <?= ($pct == 100) ? 'bg-success' : (($pct > 0) ? 'bg-warning' : 'bg-danger') ?>" 
                                                 role="progressbar" style="width: <?= $pct ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('ecommerce/detail/'.$row['id']) ?>" class="btn btn-info btn-sm" title="Detail" style="border-radius: 8px;"><i class="fas fa-eye"></i></a>
                                    <a href="<?= base_url('ecommerce/edit/'.$row['id']) ?>" class="btn btn-warning btn-sm" title="Edit" style="border-radius: 8px;"><i class="fas fa-edit"></i></a>
                                    <a href="<?= base_url('ecommerce/penilaian/'.$row['id']) ?>" class="btn btn-success btn-sm" title="Input Nilai" style="border-radius: 8px;"><i class="fas fa-clipboard-check"></i></a>
                                    
                                    <form action="<?= base_url('ecommerce/reset-nilai/'.$row['id']) ?>" method="post" class="d-inline"
                                          data-confirm-swal
                                          data-title="Reset Nilai Penilaian?"
                                          data-text="Semua nilai penilaian <?= esc($row['nama_ecommerce']) ?> akan direset dan tidak bisa dikembalikan."
                                          data-confirm-btn="Ya, Reset!">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-circle px-2" title="Reset Nilai"><i class="fas fa-undo"></i></button>
                                    </form>

                                    <form action="<?= base_url('ecommerce/delete/'.$row['id']) ?>" method="post" class="d-inline"
                                          data-confirm-swal
                                          data-title="Hapus Dompet Digital?"
                                          data-text="Data <?= esc($row['nama_ecommerce']) ?> dan semua penilaiannya akan dihapus permanen."
                                          data-confirm-btn="Ya, Hapus!">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus" style="border-radius: 8px;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(empty($ecommerceList)): ?>
                            <tr><td colspan="6" class="text-center text-muted">Data belum tersedia.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                <?= $pager->links('ecommerce', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

