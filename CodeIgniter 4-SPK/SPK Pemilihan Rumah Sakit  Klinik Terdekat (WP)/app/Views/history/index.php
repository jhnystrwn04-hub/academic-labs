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
        <h3 class="font-weight-bold text-dark mb-0">Riwayat Perhitungan Weighted Product</h3>
        
        <?php if (!empty($histories)): ?>
            <form action="<?= base_url('history/delete-all') ?>" method="POST" class="d-inline form-confirm" data-text="PERINGATAN! Anda yakin ingin menghapus SELURUH riwayat perhitungan? Data yang dihapus tidak dapat dikembalikan.">
                <button type="submit" class="btn btn-danger shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-trash-alt mr-1"></i> Hapus Semua Riwayat
                </button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success shadow-sm border-0" style="border-radius: 8px;">
            <i class="fas fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger shadow-sm border-0" style="border-radius: 8px;">
            <i class="fas fa-exclamation-triangle mr-2"></i><?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0" style="border-radius: 12px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-2">
            <h5 class="font-weight-bold mb-0"><i class="fas fa-history text-primer mr-2"></i> Log Kalkulasi Sistem</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle text-center">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th width="5%">No</th>
                            <th width="20%" class="text-left">Tanggal & Jam</th>
                            <th width="12%">Alternatif</th>
                            <th width="12%">Kriteria</th>
                            <th width="25%" class="text-left">Terbaik (Rank 1)</th>
                            <th width="10%">Skor (V)</th>
                            <th width="16%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (10 * ($pager->getCurrentPage('history') - 1)); ?>
                        <?php foreach ($histories as $h): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td class="text-left">
                                    <div class="font-weight-bold text-dark"><?= date('d M Y', strtotime($h['tanggal_hitung'])) ?></div>
                                    <small class="text-muted"><i class="fas fa-clock mr-1"></i> <?= date('H:i:s', strtotime($h['tanggal_hitung'])) ?> WIB</small>
                                </td>
                                <td><span class="badge badge-secondary px-2 py-1" style="border-radius: 6px;"><?= $h['jumlah_alternatif'] ?></span></td>
                                <td><span class="badge badge-secondary px-2 py-1" style="border-radius: 6px;"><?= $h['jumlah_kriteria'] ?></span></td>
                                <td class="text-left">
                                    <?php if ($h['terbaik'] !== 'Tidak ada data'): ?>
                                        <span class="font-weight-bold text-dark"><i class="fas fa-medal text-warning mr-1"></i> <?= esc($h['terbaik']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="font-weight-bold text-primer"><?= number_format($h['skor'], 4) ?></span>
                                </td>
                                <td>
                                    <a href="<?= base_url('history/detail/'.$h['id']) ?>" class="btn btn-info btn-sm shadow-sm" style="border-radius: 6px;" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?= base_url('history/export/'.$h['id']) ?>" class="btn btn-outline-danger btn-sm shadow-sm" style="border-radius: 6px;" title="Download PDF">
                                        <i class="fas fa-file-pdf"></i>
                                    </a>
                                    <form action="<?= base_url('history/delete/'.$h['id']) ?>" method="POST" class="d-inline form-confirm" data-text="Hapus riwayat perhitungan ini?">
                                        <button type="submit" class="btn btn-danger btn-sm shadow-sm" style="border-radius: 6px;" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (empty($histories)): ?>
                            <tr>
                                <td colspan="7" class="py-5 text-center text-muted">
                                    <i class="fas fa-folder-open mb-2" style="font-size: 2rem; opacity: 0.5;"></i><br>
                                    Belum ada riwayat perhitungan yang tersimpan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <?= $pager->links('history', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>