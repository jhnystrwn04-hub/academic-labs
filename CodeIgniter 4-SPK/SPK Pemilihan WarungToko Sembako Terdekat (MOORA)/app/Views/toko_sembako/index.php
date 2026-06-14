<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .btn-indigo { background-color: #4f46e5; color: #fff; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: #fff; }
    .card { border-radius: 12px; border: none; }
    .btn { border-radius: 8px; }
    .table-responsive { border-radius: 12px; overflow: hidden; }
</style>

<div class="container-fluid py-4">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-indigo">Manajemen Data Toko Sembako</h5>
            <a href="<?= base_url('toko_sembako/create') ?>" class="btn btn-indigo btn-sm shadow-sm">
                <i class="fas fa-plus"></i> Tambah Toko
            </a>
        </div>
        <div class="card-body">
            
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="row mb-3 align-items-center">
                <div class="col-md-6">
                    <p class="text-muted m-0">Menampilkan <strong><?= count($toko_sembako) ?></strong> dari <strong><?= $total_count ?></strong> data</p>
                </div>
                <div class="col-md-6">
                    <form action="<?= base_url('toko_sembako') ?>" method="GET">
                        <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                            <input type="text" name="q" class="form-control border-0 bg-light" placeholder="Cari kode, nama, atau alamat..." value="<?= esc($keyword) ?>">
                            <div class="input-group-append">
                                <button class="btn btn-light border-0" type="submit"><i class="fas fa-search text-muted"></i></button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="table-responsive shadow-sm">
                <table class="table table-striped table-hover m-0">
                    <thead class="bg-indigo text-white">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="20%">Nama Toko</th>
                            <th width="20%">Kontak / Jam</th>
                            <th width="25%">STATUS PENILAIAN</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($toko_sembako)): ?>
                            <tr><td colspan="6" class="text-center py-4">Data tidak ditemukan.</td></tr>
                        <?php else: ?>
                            <?php $no = 1 + (10 * ($pager->getCurrentPage() - 1)); foreach ($toko_sembako as $row): ?>
                                <?php 
                                    $terisi = $row['jumlah_terisi'] ?? 0;
                                    $pct = $totalKriteria > 0 ? round(($terisi / $totalKriteria) * 100) : 0;
                                    $colorClass = ($pct == 100) ? 'success' : (($pct > 0) ? 'warning' : 'danger');
                                ?>
                                <tr>
                                    <td class="text-center align-middle"><?= $no++ ?></td>
                                    <td class="align-middle"><span class="badge badge-light border border-secondary"><?= esc($row['kode_toko']) ?></span></td>
                                    <td class="align-middle font-weight-bold"><?= esc($row['nama_toko']) ?></td>
                                    <td class="align-middle">
                                        <small><i class="fas fa-phone text-muted"></i> <?= esc($row['kontak'] ?: '-') ?></small><br>
                                        <small><i class="fas fa-clock text-muted"></i> <?= esc($row['jam_operasional'] ?: '-') ?></small>
                                    </td>
                                    <td class="align-middle">
                                        <div style="min-width: 160px;">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="font-weight-bold text-dark"><?= $terisi ?>/<?= $totalKriteria ?> Kriteria</small>
                                                <small class="font-weight-bold text-<?= $colorClass ?>"><?= $pct ?>%</small>
                                            </div>
                                            <div class="progress shadow-sm" style="height: 8px; border-radius: 4px;">
                                                <div class="progress-bar bg-<?= $colorClass ?>" role="progressbar" style="width: <?= $pct ?>%" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle">
                                        <a href="<?= base_url('toko_sembako/detail/' . $row['id']) ?>" class="btn btn-info btn-sm shadow-sm" title="Detail"><i class="fas fa-eye"></i></a>
                                        <a href="<?= base_url('toko_sembako/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm shadow-sm text-white" title="Edit"><i class="fas fa-edit"></i></a>
                                        <a href="<?= base_url('toko_sembako/penilaian/' . $row['id']) ?>" class="btn btn-success btn-sm shadow-sm" title="Input Nilai"><i class="fas fa-clipboard-check"></i></a>
                                        
                                        <form action="<?= base_url('toko_sembako/reset-nilai/' . $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Reset semua nilai penilaian untuk <?= esc($row['nama_toko']) ?>? Data tidak bisa dikembalikan.')">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm rounded-circle shadow-sm" style="width: 30px; height: 30px; padding: 0;" title="Reset Nilai"><i class="fas fa-undo" style="font-size: 12px;"></i></button>
                                        </form>

                                        <form action="<?= base_url('toko_sembako/delete/' . $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data toko <?= esc($row['nama_toko']) ?>? Semua data penilaian terkait juga akan terhapus.')">
                                            <button type="submit" class="btn btn-danger btn-sm shadow-sm" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 d-flex justify-content-center">
                <?= $pager->links('default', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?> 
