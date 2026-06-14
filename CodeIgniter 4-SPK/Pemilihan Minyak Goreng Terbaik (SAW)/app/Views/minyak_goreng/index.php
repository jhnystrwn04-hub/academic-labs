<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: 0; }
    .custom-input { border: 0; border-radius: 8px; }
    .badge-indigo { background-color: #e0e7ff; color: #4f46e5; font-weight: 600; border-radius: 6px; }
</style>

<div class="container-fluid py-4">
    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius: 8px;">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('warning')) : ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert" style="border-radius: 8px;">
            <?= session()->getFlashdata('warning') ?>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    <?php endif; ?>

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-top-left-radius: 12px; border-top-right-radius: 12px;">
            <h5 class="m-0 font-weight-bold text-dark">Manajemen Data Minyak Goreng</h5>
            <a href="<?= base_url('minyak-goreng/create') ?>" class="btn btn-indigo shadow-sm">
                <i class="fas fa-plus-circle mr-1"></i> Tambah Minyak Goreng
            </a>
        </div>
        
        <div class="card-body">
            <form action="<?= base_url('minyak-goreng') ?>" method="get" class="mb-4">
                <div class="input-group bg-light shadow-sm" style="border-radius: 8px; padding: 2px;">
                    <div class="input-group-prepend border-0">
                        <span class="btn border-0 bg-light text-muted">
                            <i class="fas fa-search"></i>
                        </span>
                    </div>
                    <input type="text" name="q" value="<?= esc($keyword) ?>" placeholder="Cari berdasarkan nama atau kode merek..." class="form-control custom-input bg-light border-0" aria-label="Search">
                    <?php if (!empty($keyword)) : ?>
                        <div class="input-group-append">
                            <a href="<?= base_url('minyak-goreng') ?>" class="btn btn-light border-0 bg-light text-muted">
                                <i class="fas fa-times"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-indigo" style="border-top-left-radius: 0; border-bottom-left-radius: 0;">Cari</button>
                    </div>
                </div>
            </form>

            <div class="d-flex justify-content-between align-items-center mb-3">
                <small class="text-muted font-italic">
                    Menampilkan <?= count($minyak_goreng) ?> dari <?= esc($totalCount) ?> total entitas alternatif minyak goreng.
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover vertical-align-middle">
                    <thead style="background-color: #f8fafc;">
                        <tr>
                            <th width="60px" class="text-center">No</th>
                            <th width="120px">Kode</th>
                            <th>Nama Merek</th>
                            <th>Deskripsi / Karakteristik</th>
                            <th width="220px">Status Penilaian</th>
                            <th width="240px" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($minyak_goreng) && is_array($minyak_goreng)) : ?>
                            <?php $no = 1 + (10 * (($pager ? $pager->getCurrentPage() : 1) - 1)); ?>
                            <?php foreach ($minyak_goreng as $row) : ?>
                                <?php 
                                    $pct = $totalKriteria > 0 ? round(($row['jumlah_terisi'] / $totalKriteria) * 100) : 0; 
                                ?>
                                <tr>
                                    <td class="text-center font-weight-bold text-muted"><?= $no++ ?></td>
                                    <td><span class="badge badge-indigo py-1 px-2"><?= esc($row['kode_minyak']) ?></span></td>
                                    <td class="font-weight-bold text-dark"><?= esc($row['nama_minyak']) ?></td>
                                    <td class="text-muted"><small><?= esc($row['deskripsi']) ?></small></td>
                                    <td>
                                        <div style="min-width: 160px;">
                                            <div class="d-flex justify-content-between mb-1">
                                                <small class="font-weight-bold text-dark"><?= esc($row['jumlah_terisi']) ?>/<?= esc($totalKriteria) ?> Kriteria</small>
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
                                        <div class="btn-group" role="group">
                                            <a href="<?= base_url('minyak-goreng/detail/' . $row['id']) ?>" class="btn btn-info btn-sm" style="border-radius: 8px 0 0 8px;" title="Detail Data">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('minyak-goreng/edit/' . $row['id']) ?>" class="btn btn-warning btn-sm text-white" title="Edit Data">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="<?= base_url('minyak-goreng/penilaian/' . $row['id']) ?>" class="btn btn-success btn-sm" title="Input Nilai Kriteria">
                                                <i class="fas fa-clipboard-check"></i>
                                            </a>
                                            
                                            <form id="form-reset-<?= $row['id'] ?>" action="<?= base_url('minyak-goreng/reset-nilai/' . $row['id']) ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="button" class="btn btn-outline-secondary btn-sm" style="border-radius: 0; border-left: 0; border-right: 0;" title="Reset Matriks Nilai" onclick="confirmReset(<?= $row['id'] ?>)">
                                                    <i class="fas fa-undo-alt"></i>
                                                </button>
                                            </form>

                                            <form id="form-hapus-<?= $row['id'] ?>" action="<?= base_url('minyak-goreng/delete/' . $row['id']) ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="button" class="btn btn-danger btn-sm" style="border-radius: 0 8px 8px 0;" title="Hapus Data" onclick="confirmDelete(<?= $row['id'] ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-5">
                                    <i class="fas fa-folder-open fa-2x mb-2 d-block text-gray-400"></i>
                                    Tidak ditemukan data alternatif minyak goreng dalam sistem.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <?= $pager ? $pager->links('default', 'bootstrap_pagination') : '' ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function confirmReset(id) {
    Swal.fire({
        title: 'Yakin mereset nilai?',
        text: 'Semua nilai penilaian untuk merek ini akan dihapus dan tidak bisa dikembalikan.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#f59e0b',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Reset!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-reset-' + id).submit();
        }
    });
}

function confirmDelete(id) {
    Swal.fire({
        title: 'Yakin?',
        text: 'Data minyak goreng dan seluruh penilaiannya akan dihapus permanen.',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById('form-hapus-' + id).submit();
        }
    });
}
</script>
<?= $this->endSection() ?>