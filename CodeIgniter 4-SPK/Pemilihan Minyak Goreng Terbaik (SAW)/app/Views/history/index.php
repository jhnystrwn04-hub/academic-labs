<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .btn-indigo { background-color: #4f46e5; color: white; border-radius: 8px; border: none; }
    .btn-indigo:hover { background-color: #4338ca; color: white; }
    .card-custom { border-radius: 12px; border: 0; }
</style>

<div class="container-fluid py-4">

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" style="border-radius: 8px;">
            <i class="fas fa-exclamation-triangle mr-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php endif; ?>

    <div class="card card-custom shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center" style="border-radius: 12px 12px 0 0;">
            <h5 class="m-0 font-weight-bold text-dark"><i class="fas fa-history text-indigo mr-2"></i>Riwayat Perhitungan SAW</h5>
            <?php if (!empty($history)) : ?>
                <form action="<?= base_url('history/delete-all') ?>" method="post" onsubmit="return confirm('PERINGATAN: Apakah Anda yakin ingin menghapus SELURUH riwayat perhitungan? Data yang dihapus tidak dapat dikembalikan.');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger font-weight-bold shadow-sm" style="border-radius: 8px;">
                        <i class="fas fa-trash-alt mr-1"></i> Hapus Semua Data
                    </button>
                </form>
            <?php endif; ?>
        </div>
        
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th class="text-center" width="60">No</th>
                            <th width="180">Tanggal & Jam</th>
                            <th class="text-center" width="130">Jml Alternatif</th>
                            <th class="text-center" width="130">Jml Kriteria</th>
                            <th>Alternatif Terbaik (Rank 1)</th>
                            <th width="150" class="text-center">Skor Tertinggi</th>
                            <th width="200" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($history) && is_array($history)) : ?>
                            <?php $no = 1 + (10 * ((pager ? $pager->getCurrentPage() : 1) - 1)); ?>
                            <?php foreach ($history as $row) : ?>
                                <tr>
                                    <td class="text-center font-weight-bold text-muted"><?= $no++ ?></td>
                                    <td>
                                        <span class="font-weight-bold text-dark"><?= date('d M Y', strtotime($row['tanggal_hitung'])) ?></span><br>
                                        <small class="text-muted"><i class="far fa-clock mr-1"></i><?= date('H:i', strtotime($row['tanggal_hitung'])) ?> WIB</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-light border px-2 py-1"><?= esc($row['jumlah_alternatif']) ?></span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-light border px-2 py-1"><?= esc($row['jumlah_kriteria']) ?></span>
                                    </td>
                                    <td class="font-weight-bold text-indigo">
                                        🥇 <?= esc($row['best_nama']) ?>
                                    </td>
                                    <td class="text-center font-weight-bold">
                                        <?= number_format($row['best_skor'], 4) ?>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="<?= base_url('history/detail/' . $row['id']) ?>" class="btn btn-info btn-sm text-white" title="Lihat Detail" style="border-radius: 8px 0 0 8px;">
                                                <i class="fas fa-eye"></i> Detail
                                            </a>
                                            <a href="<?= base_url('history/export/' . $row['id']) ?>" target="_blank" class="btn btn-outline-danger btn-sm bg-white" title="Export PDF">
                                                <i class="fas fa-file-pdf"></i>
                                            </a>
                                            <form action="<?= base_url('history/delete/' . $row['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus riwayat tanggal <?= date('d M Y', strtotime($row['tanggal_hitung'])) ?> ini?');">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-danger btn-sm" style="border-radius: 0 8px 8px 0;" title="Hapus Riwayat">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 d-block opacity-50"></i>
                                    Belum ada riwayat perhitungan yang tersimpan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <?= $pager ? $pager->links('default', 'bootstrap_pagination') : '' ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>