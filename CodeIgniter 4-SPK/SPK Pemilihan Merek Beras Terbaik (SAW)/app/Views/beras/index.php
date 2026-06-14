<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-indigo { background-color: #d97706; color: white; border: none; }
    .btn-indigo:hover { background-color: #b45309; color: white; }
    .badge-indigo { background-color: #fef3c7; color: #b45309; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .table-hover tbody tr:hover { background-color: #f8fafc; }
</style>

<div class="container-fluid py-4">
    <div class="card card-custom">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0 d-flex justify-content-between align-items-center">
            <h4 class="mb-0 font-weight-bold text-dark">Manajemen Data Beras</h4>
            <a href="<?= base_url('beras/create') ?>" class="btn btn-indigo rounded-lg shadow-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Beras
            </a>
        </div>
        
        <div class="card-body">
            <form action="<?= base_url('beras') ?>" method="GET" class="mb-4">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <div class="input-group shadow-sm" style="border-radius: 8px; overflow: hidden;">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <input type="text" name="q" class="form-control border-0 bg-light" placeholder="Cari kode, nama, atau jenis beras..." value="<?= esc($keyword) ?>">
                            <div class="input-group-append">
                                <button class="btn btn-indigo" type="submit">Cari</button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-right mt-3 mt-md-0">
                        <small class="text-muted font-weight-bold">Menampilkan data dari total <?= $total_count ?> entitas</small>
                    </div>
                </div>
            </form>

            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger border-0 shadow-sm" style="border-radius: 8px;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="text-uppercase text-muted" style="font-size: 0.8rem; letter-spacing: 1px;">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Kode</th>
                            <th width="20%">Nama Beras</th>
                            <th width="15%">Jenis / Harga</th>
                            <th width="25%">Status Penilaian</th>
                            <th width="25%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (10 * ($pager->getCurrentPage('beras') - 1)); ?>
                        <?php foreach ($beras as $row) : ?>
                            <?php 
                                $pct = $total_kriteria > 0 ? round(($row['jumlah_terisi'] / $total_kriteria) * 100) : 0;
                                $barColor = ($pct == 100) ? 'bg-success' : (($pct > 0) ? 'bg-warning' : 'bg-danger');
                                $textColor = ($pct == 100) ? 'text-success' : (($pct > 0) ? 'text-warning' : 'text-danger');
                            ?>
                            <tr>
                                <td class="font-weight-bold"><?= $no++ ?></td>
                                <td><span class="badge badge-indigo px-2 py-1"><?= esc($row['kode_beras']) ?></span></td>
                                <td class="font-weight-bold text-dark"><?= esc($row['nama_beras']) ?></td>
                                <td>
                                    <div class="text-muted small"><?= esc($row['jenis_beras']) ?></div>
                                    <div class="font-weight-bold text-success">Rp <?= number_format($row['harga_per_kg'], 0, ',', '.') ?></div>
                                </td>
                                <td>
                                    <div style="min-width: 160px;">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="font-weight-bold text-dark"><?= $row['jumlah_terisi'] ?>/<?= $total_kriteria ?> Kriteria</small>
                                            <small class="font-weight-bold <?= $textColor ?>">
                                                <?= $pct ?>%
                                            </small>
                                        </div>
                                        <div class="progress shadow-sm" style="height: 8px; border-radius: 4px; background-color: #f1f5f9;">
                                            <div class="progress-bar <?= $barColor ?>" role="progressbar" style="width: <?= $pct ?>%"></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                        <a href="<?= base_url('beras/detail/' . $row['id']) ?>" class="btn btn-info btn-sm shadow-sm" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('beras/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm shadow-sm text-white" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?= base_url('beras/penilaian/' . $row['id']) ?>" class="btn btn-success btn-sm shadow-sm" title="Input Nilai">
                                            <i class="fas fa-clipboard-check"></i>
                                        </a>
                                        
                                        <form id="form-reset-<?= $row['id'] ?>" action="<?= base_url('beras/reset-nilai/' . $row['id']) ?>" method="POST" class="d-inline">
                                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-circle shadow-sm" style="width: 30px; height: 30px; padding: 0;" title="Reset Nilai" onclick="confirmReset('<?= $row['id'] ?>', '<?= esc($row['nama_beras']) ?>')">
                                                <i class="fas fa-undo" style="font-size: 10px;"></i>
                                            </button>
                                        </form>

                                        <form id="form-hapus-<?= $row['id'] ?>" action="<?= base_url('beras/delete/' . $row['id']) ?>" method="POST" class="d-inline">
                                            <button type="button" class="btn btn-danger btn-sm shadow-sm" title="Hapus" onclick="confirmDelete('<?= $row['id'] ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if(empty($beras)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Belum ada data beras.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 d-flex justify-content-end">
                <?= $pager->links('beras', 'default_full') ?>
            </div>
        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin?', 
        text: 'Data tidak bisa dikembalikan.', 
        icon: 'warning',
        showCancelButton: true, 
        confirmButtonColor: '#ef4444', 
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => { 
        if(result.isConfirmed) { 
            document.getElementById('form-hapus-'+id).submit(); 
        } 
    });
}
function confirmReset(id, nama) {
    Swal.fire({
        title: 'Yakin?', 
        text: 'Reset semua nilai penilaian untuk ' + nama + '? Data tidak bisa dikembalikan.', 
        icon: 'warning',
        showCancelButton: true, 
        confirmButtonColor: '#ef4444', 
        confirmButtonText: 'Ya, Lanjutkan!'
    }).then((result) => { 
        if(result.isConfirmed) { 
            document.getElementById('form-reset-'+id).submit(); 
        } 
    });
}
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>