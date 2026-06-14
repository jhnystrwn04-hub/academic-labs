<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: #fff; }
    .btn-indigo { background-color: #4f46e5; color: #fff; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: #fff; }
    .btn-outline-danger { border-color: #dc3545; color: #dc3545; }
    .btn-outline-danger:hover { background-color: #dc3545; color: #fff; }
    .card { border-radius: 12px; border: none; }
    .btn { border-radius: 8px; }
    .table-responsive { border-radius: 12px; overflow: hidden; }
</style>

<div class="container-fluid py-4">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3 border-bottom-0">
            <h5 class="m-0 font-weight-bold text-indigo"><i class="fas fa-history"></i> Riwayat Perhitungan MOORA</h5>
            <?php if (!empty($historyData)): ?>
                <form action="<?= base_url('history/delete-all') ?>" method="post" class="m-0" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus SEMUA riwayat perhitungan? Data yang dihapus tidak dapat dikembalikan.')">
                    <button type="submit" class="btn btn-danger btn-sm shadow-sm font-weight-bold">
                        <i class="fas fa-trash-alt"></i> Hapus Semua
                    </button>
                </form>
            <?php endif; ?>
        </div>
        <div class="card-body">
            
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
                    <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            <?php endif; ?>

            <div class="table-responsive shadow-sm">
                <table class="table table-striped table-hover m-0">
                    <thead class="bg-indigo text-white">
                        <tr>
                            <th class="text-center" width="5%">No</th>
                            <th width="20%">Tanggal & Waktu</th>
                            <th class="text-center" width="10%">Alternatif</th>
                            <th class="text-center" width="10%">Kriteria</th>
                            <th width="20%">Terbaik (Rank 1)</th>
                            <th width="15%">Skor Yi</th>
                            <th class="text-center" width="20%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($historyData)): ?>
                            <tr><td colspan="7" class="text-center py-4">Belum ada riwayat perhitungan.</td></tr>
                        <?php else: ?>
                            <?php $no = 1 + (10 * ($pager->getCurrentPage() - 1)); foreach ($historyData as $row): ?>
                                <tr>
                                    <td class="text-center align-middle"><?= $no++ ?></td>
                                    <td class="align-middle">
                                        <div class="font-weight-bold text-dark"><?= date('d M Y', strtotime($row['tanggal_hitung'])) ?></div>
                                        <small class="text-muted"><i class="far fa-clock"></i> <?= date('H:i:s', strtotime($row['tanggal_hitung'])) ?> WIB</small>
                                    </td>
                                    <td class="text-center align-middle"><span class="badge badge-light border"><?= $row['jumlah_alternatif'] ?></span></td>
                                    <td class="text-center align-middle"><span class="badge badge-light border"><?= $row['jumlah_kriteria'] ?></span></td>
                                    <td class="align-middle">
                                        <?php if($row['terbaik'] !== '-'): ?>
                                            <span class="font-weight-bold text-indigo"><i class="fas fa-medal text-warning"></i> <?= esc($row['terbaik']) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="align-middle">
                                        <?php if($row['skor_terbaik'] !== '-'): ?>
                                            <span class="badge badge-success px-2 py-1" style="font-size:0.9rem;"><?= number_format($row['skor_terbaik'], 4) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center align-middle">
                                        <a href="<?= base_url('history/detail/' . $row['id']) ?>" class="btn btn-info btn-sm shadow-sm" title="Detail"><i class="fas fa-eye"></i> Detail</a>
                                        <a href="<?= base_url('history/export/' . $row['id']) ?>" class="btn btn-outline-danger btn-sm shadow-sm bg-white" title="Export PDF"><i class="fas fa-file-pdf"></i></a>
                                        <form action="<?= base_url('history/delete/' . $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus riwayat tanggal <?= date('d M Y', strtotime($row['tanggal_hitung'])) ?> ini?')">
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
