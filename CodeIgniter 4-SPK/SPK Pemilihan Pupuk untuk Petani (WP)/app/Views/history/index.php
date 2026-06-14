<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm" style="border-radius: 12px;">
    <div class="card-header bg-white border-0 pt-4 pb-2 d-flex justify-content-between align-items-center">
        <h5 class="text-indigo font-weight-bold mb-0">Riwayat Perhitungan WP</h5>
        
        <form action="<?= base_url('history/delete-all') ?>" method="post" class="d-inline" id="form-hapus-semua">
            <button type="submit" class="btn btn-danger font-weight-bold px-3 shadow-sm" style="border-radius: 8px;" onclick="confirmSwal(event, 'hapus-semua', 'Peringatan: Apakah Anda yakin ingin menghapus SEMUA riwayat perhitungan? Data yang dihapus tidak dapat dikembalikan.')">
                <i class="fa fa-trash-alt mr-1"></i> Hapus Semua
            </button>
        </form>
    </div>
    
    <div class="card-body">
        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success border-0 shadow-sm" style="border-radius: 8px;">
                <i class="fa fa-check-circle mr-2"></i><?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <?php if (empty($history)): ?>
            <div class="text-center py-5">
                <i class="fa fa-history fa-4x text-muted mb-3 opacity-50"></i>
                <h5 class="text-muted">Belum ada riwayat perhitungan.</h5>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover table-striped text-center align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal & Jam</th>
                            <th>Jml Alternatif</th>
                            <th>Jml Kriteria</th>
                            <th class="text-left">Terbaik (Rank 1)</th>
                            <th>Skor (V)</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1 + (10 * (current_url(true)->getVar('page_history') ?? 0));
                        foreach ($history as $h): 
                        ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <span class="font-weight-bold text-dark"><?= date('d M Y', strtotime($h['tanggal_hitung'])) ?></span><br>
                                <small class="text-muted"><?= date('H:i:s', strtotime($h['tanggal_hitung'])) ?></small>
                            </td>
                            <td><span class="badge badge-secondary p-2"><?= $h['jumlah_alternatif'] ?></span></td>
                            <td><span class="badge badge-secondary p-2"><?= $h['jumlah_kriteria'] ?></span></td>
                            <td class="text-left">
                                <span class="badge text-white" style="background: linear-gradient(to right, #10b981, #059669);"><i class="fa fa-crown mr-1"></i><?= esc($h['terbaik']) ?></span>
                            </td>
                            <td class="font-weight-bold text-indigo"><?= number_format($h['skor_terbaik'], 4) ?></td>
                            <td>
                                <a href="<?= base_url('history/detail/'.$h['id']) ?>" class="btn btn-info btn-sm shadow-sm" title="Lihat Detail"><i class="fa fa-info-circle"></i></a>
                                <a href="<?= base_url('history/export/'.$h['id']) ?>" class="btn btn-outline-danger btn-sm shadow-sm mx-1" title="Export PDF"><i class="fa fa-file-pdf"></i></a>
                                <form action="<?= base_url('history/delete/'.$h['id']) ?>" method="post" class="d-inline" id="form-hapus-<?= $h['id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm shadow-sm" onclick="confirmSwal(event, 'hapus-<?= $h['id'] ?>', 'Hapus riwayat ini?')" title="Hapus"><i class="fa fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-3">
                <?= $pager->links('history', 'bootstrap_pagination') ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>