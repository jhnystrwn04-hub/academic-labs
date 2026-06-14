<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-primer { background-color: #0ba360; color: white; border: none; }
    .btn-primer:hover { background-color: #09874f; color: white; }
    .text-primer { color: #0ba360; }
    .badge-primer { background-color: #0ba360; color: white; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="font-weight-bold text-dark mb-0">Manajemen Data Fasilitas Kesehatan</h3>
        <a href="<?= base_url('faskes/create') ?>" class="btn btn-primer shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-plus mr-1"></i> Tambah Faskes
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
            <form action="<?= base_url('faskes') ?>" method="GET" class="row align-items-center">
                <div class="col-md-4">
                    <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                        <div class="input-group-prepend">
                            <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                        </div>
                        <input type="text" name="q" class="form-control bg-light border-0" placeholder="Cari nama atau kode..." value="<?= esc($keyword) ?>">
                    </div>
                </div>
                <div class="col-md-8 text-right text-muted">
                    <small>Menampilkan data fasilitas kesehatan yang terdaftar.</small>
                </div>
            </form>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead class="text-muted">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="25%">Nama Fasilitas</th>
                            <th width="20%">Status BPJS</th>
                            <th width="20%">STATUS PENILAIAN</th>
                            <th width="20%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (10 * ($pager->getCurrentPage('faskes') - 1)); ?>
                        <?php foreach ($faskes as $row): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="badge badge-primer" style="border-radius: 6px;"><?= esc($row['kode_faskes']) ?></span></td>
                                <td class="font-weight-bold text-dark"><?= esc($row['nama_faskes']) ?></td>
                                <td><?= esc($row['status_bpjs']) ?></td>
                                <td>
                                    <?php 
                                        $pct = $totalKriteria > 0 ? round($row['jumlah_terisi'] / $totalKriteria * 100) : 0; 
                                        $colorClass = ($pct == 100) ? 'success' : (($pct > 0) ? 'warning' : 'danger');
                                    ?>
                                    <div style="min-width: 160px;">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="font-weight-bold text-dark"><?= $row['jumlah_terisi'] ?>/<?= $totalKriteria ?> Kriteria</small>
                                            <small class="font-weight-bold text-<?= $colorClass ?>">
                                                <?= $pct ?>%
                                            </small>
                                        </div>
                                        <div class="progress shadow-sm" style="height: 8px; border-radius: 4px;">
                                            <div class="progress-bar bg-<?= $colorClass ?>" role="progressbar" style="width: <?= $pct ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="<?= base_url('faskes/detail/'.$row['id']) ?>" class="btn btn-info btn-sm shadow-sm" style="border-radius: 6px;" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('faskes/edit/'.$row['id']) ?>" class="btn btn-warning btn-sm shadow-sm" style="border-radius: 6px;" title="Edit">
                                        <i class="fas fa-edit text-white"></i>
                                    </a>
                                    <a href="<?= base_url('faskes/penilaian/'.$row['id']) ?>" class="btn btn-success btn-sm shadow-sm" style="border-radius: 6px;" title="Input Nilai">
                                        <i class="fas fa-clipboard-check"></i>
                                    </a>
                                    
                                    <form action="<?= base_url('faskes/reset-nilai/'.$row['id']) ?>" method="POST" class="d-inline form-confirm" data-text="Reset semua nilai penilaian untuk <?= esc($row['nama_faskes']) ?>? Data tidak bisa dikembalikan.">
                                        <button type="submit" class="btn btn-outline-secondary btn-sm rounded-circle shadow-sm" title="Reset Nilai">
                                            <i class="fas fa-undo"></i>
                                        </button>
                                    </form>

                                    <form action="<?= base_url('faskes/delete/'.$row['id']) ?>" method="POST" class="d-inline form-confirm" data-text="Hapus data <?= esc($row['nama_faskes']) ?>? Semua data penilaian terkait juga akan terhapus.">
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" style="border-radius: 6px;" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(empty($faskes)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Data tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-end mt-3">
                <?= $pager->links('faskes', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>