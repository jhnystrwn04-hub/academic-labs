<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .text-indigo { color: #4f46e5 !important; }
    .bg-indigo { background-color: #4f46e5 !important; color: white; }
    .btn-outline-indigo { color: #4f46e5; border-color: #4f46e5; }
    .btn-outline-indigo:hover { background-color: #4f46e5; color: white; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
</style>

<div class="container-fluid">
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success" style="border-radius: 8px;"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>
    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger" style="border-radius: 8px;"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card card-custom mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-indigo">Riwayat Perhitungan Weighted Product (WP)</h5>
            
            <?php if(!empty($historyList)): ?>
            <form action="<?= base_url('history/delete-all') ?>" method="post"
                  data-confirm-swal
                  data-title="Hapus Semua Riwayat?"
                  data-text="PERINGATAN: Seluruh riwayat perhitungan akan dihapus permanen dan tidak dapat dikembalikan."
                  data-confirm-btn="Ya, Hapus Semua!">
                <button type="submit" class="btn btn-danger btn-sm font-weight-bold" style="border-radius: 8px;">
                    <i class="fas fa-trash-alt mr-1"></i> Hapus Semua
                </button>
            </form>
            <?php endif; ?>
        </div>
        
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle m-0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">Tanggal & Jam</th>
                            <th width="15%" class="text-center">Jml Alternatif</th>
                            <th width="15%" class="text-center">Jml Kriteria</th>
                            <th width="20%">Terbaik (Rank 1)</th>
                            <th width="10%" class="text-center">Skor</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (10 * ($pager->getCurrentPage('history') - 1)); ?>
                        <?php foreach($historyList as $row): ?>
                        <tr>
                            <td class="text-center font-weight-bold text-muted"><?= $no++ ?></td>
                            <td>
                                <i class="far fa-calendar-alt text-muted mr-1"></i> 
                                <?= date('d M Y, H:i', strtotime($row['tanggal_hitung'])) ?>
                            </td>
                            <td class="text-center"><span class="badge badge-light border px-2 py-1"><?= $row['jumlah_alternatif'] ?></span></td>
                            <td class="text-center"><span class="badge badge-light border px-2 py-1"><?= $row['jumlah_kriteria'] ?></span></td>
                            <td class="font-weight-bold text-indigo">
                                <i class="fas fa-trophy text-warning mr-1"></i> <?= esc($row['terbaik_nama']) ?>
                            </td>
                            <td class="text-center font-weight-bold">
                                <?= is_numeric($row['terbaik_skor']) ? number_format($row['terbaik_skor'], 4) : '-' ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="<?= base_url('history/detail/'.$row['id']) ?>" class="btn btn-info btn-sm" title="Lihat Detail" style="border-radius: 6px;"><i class="fas fa-eye"></i></a>
                                    <a href="<?= base_url('history/export/'.$row['id']) ?>" target="_blank" class="btn btn-outline-danger btn-sm" title="Export PDF" style="border-radius: 6px;"><i class="fas fa-file-pdf"></i></a>
                                    <form action="<?= base_url('history/delete/'.$row['id']) ?>" method="post" class="d-inline"
                                          data-confirm-swal
                                          data-title="Hapus Riwayat Ini?"
                                          data-text="Riwayat perhitungan tanggal <?= date('d M Y', strtotime($row['tanggal_hitung'])) ?> akan dihapus permanen."
                                          data-confirm-btn="Ya, Hapus!">
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus" style="border-radius: 6px;"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($historyList)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                                <span class="text-muted">Belum ada riwayat perhitungan yang tersimpan.</span>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3 px-3 pb-2">
                <?= $pager->links('history', 'default_full') ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

