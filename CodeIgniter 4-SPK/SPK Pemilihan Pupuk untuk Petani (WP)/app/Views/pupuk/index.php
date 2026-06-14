<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 d-flex justify-content-between align-items-center">
        <h5 class="font-weight-bold text-indigo">Manajemen Data Pupuk</h5>
        <a href="<?= base_url('pupuk/create') ?>" class="btn btn-indigo text-white px-3" style="border-radius: 8px;">+ Tambah Pupuk</a>
    </div>
    <div class="card-body">
        <form action="<?= base_url('pupuk') ?>" method="get" class="mb-3">
            <div class="input-group" style="max-width: 400px;">
                <input type="text" name="q" class="form-control border-0 bg-light" placeholder="Cari pupuk..." value="<?= esc($keyword) ?>">
                <div class="input-group-append">
                    <button class="btn btn-indigo text-white" type="submit">Search</button>
                </div>
            </div>
        </form>

        <p class="text-muted small">Menampilkan <?= count($pupuk) ?> dari <?= $total_count ?> data</p>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Pupuk</th>
                        <th>Jenis</th>
                        <th>Status Penilaian</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1 + (10 * (current_url(true)->getVar('page_pupuk') ?? 0)); ?>
                    <?php foreach ($pupuk as $row): 
                        $pct = $totalKriteria > 0 ? round($row['jumlah_terisi'] / $totalKriteria * 100) : 0;
                    ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><span class="badge badge-light"><?= $row['kode_pupuk'] ?></span></td>
                        <td class="font-weight-bold"><?= esc($row['nama_pupuk']) ?></td>
                        <td><?= esc($row['jenis_pupuk']) ?></td>
                        <td>
                            <div style="min-width: 160px;">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="font-weight-bold text-dark"><?= $row['jumlah_terisi'] ?>/<?= $totalKriteria ?> Kriteria</small>
                                    <small class="font-weight-bold <?= ($pct==100)?'text-success':(($pct>0)?'text-warning':'text-danger') ?>">
                                        <?= $pct ?>%
                                    </small>
                                </div>
                                <div class="progress shadow-sm" style="height: 8px; border-radius: 4px;">
                                    <div class="progress-bar <?= ($pct==100)?'bg-success':(($pct>0)?'bg-warning':'bg-danger') ?>" role="progressbar" style="width: <?= $pct ?>%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <a href="<?= base_url('pupuk/detail/'.$row['id']) ?>" class="btn btn-info btn-sm"><i class="fa fa-eye"></i></a>
                            <a href="<?= base_url('pupuk/edit/'.$row['id']) ?>" class="btn btn-warning btn-sm"><i class="fa fa-edit"></i></a>
                            <a href="<?= base_url('pupuk/penilaian/'.$row['id']) ?>" class="btn btn-success btn-sm"><i class="fa fa-clipboard-check"></i></a>
                            <form action="<?= base_url('pupuk/reset-nilai/'.$row['id']) ?>" method="post" class="d-inline" id="form-reset-<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-outline-secondary btn-sm rounded-circle" onclick="confirmSwal(event, 'reset-<?= $row['id'] ?>', 'Reset semua nilai?')"><i class="fa fa-undo"></i></button>
                            </form>
                            <form action="<?= base_url('pupuk/delete/'.$row['id']) ?>" method="post" class="d-inline" id="form-hapus-<?= $row['id'] ?>">
                                <button type="submit" class="btn btn-danger btn-sm" onclick="confirmSwal(event, 'hapus-<?= $row['id'] ?>', 'Hapus data?')"><i class="fa fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?= $pager->links('pupuk', 'bootstrap_pagination') ?>
    </div>
</div>
<?= $this->endSection() ?>