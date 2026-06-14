<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<style>
    .bg-indigo { background-color: #d97706 !important; color: white; }
    .text-indigo { color: #d97706 !important; }
    .btn-outline-danger { border-radius: 8px; font-weight: 600; }
    .card-custom { border-radius: 12px; border: none; box-shadow: 0 4px 6px rgba(0,0,0,0.05); }
    .table-hover tbody tr:hover { background-color: #f8fafc; }
</style>

<div class="container-fluid py-4">
    
    <div class="card card-custom mb-4">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h4 class="mb-0 font-weight-bold text-dark"><i class="fas fa-history text-indigo mr-2"></i>Riwayat Perhitungan SAW</h4>
                <p class="text-muted small mb-0 mt-1">Daftar log eksekusi kalkulasi matriks sistem pendukung keputusan.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <?php if(!empty($histories)): ?>
                    <form id="form-hapus-semua" action="<?= base_url('history/delete-all') ?>" method="POST">
                        <button type="button" class="btn btn-danger shadow-sm" style="border-radius: 8px;" onclick="confirmDeleteAll()">
                            <i class="fas fa-trash-alt mr-1"></i> Hapus Semua Riwayat
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
        <div class="card-body pt-0">
            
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
                            <th width="5%" class="text-center">No</th>
                            <th width="20%">Tanggal & Waktu</th>
                            <th width="15%" class="text-center">Parameter</th>
                            <th width="30%">Hasil Terbaik (Peringkat 1)</th>
                            <th width="15%" class="text-center">Skor Preferensi</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1 + (10 * ($pager->getCurrentPage('history') - 1)); ?>
                        <?php foreach ($histories as $h) : ?>
                            <tr>
                                <td class="text-center font-weight-bold"><?= $no++ ?></td>
                                <td>
                                    <span class="font-weight-bold text-dark d-block"><?= date('d M Y', strtotime($h['tanggal_hitung'])) ?></span>
                                    <span class="text-muted small"><i class="far fa-clock mr-1"></i> <?= date('H:i:s', strtotime($h['tanggal_hitung'])) ?> WIB</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-indigo mb-1" title="Jumlah Alternatif"><?= $h['jumlah_alternatif'] ?> Alternatif</span><br>
                                    <span class="badge badge-secondary" title="Jumlah Kriteria"><?= $h['jumlah_kriteria'] ?> Kriteria</span>
                                </td>
                                <td>
                                    <span class="badge badge-warning text-dark px-2 py-1 mr-1" style="font-size: 0.75rem;">🥇 JUARA</span>
                                    <strong class="text-dark"><?= esc($h['best_nama']) ?></strong>
                                    <small class="text-muted d-block mt-1">Kode: <?= esc($h['best_kode']) ?></small>
                                </td>
                                <td class="text-center">
                                    <span class="font-weight-bold text-indigo" style="font-size: 1.1rem;"><?= number_format($h['best_nilai'], 4) ?></span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center align-items-center" style="gap: 5px;">
                                        <a href="<?= base_url('history/detail/' . $h['id']) ?>" class="btn btn-info btn-sm shadow-sm" title="Lihat Detail">
                                            <i class="fas fa-list"></i>
                                        </a>
                                        <a href="<?= base_url('history/export/' . $h['id']) ?>" class="btn btn-outline-danger btn-sm shadow-sm" title="Export PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        <form id="form-hapus-<?= $h['id'] ?>" action="<?= base_url('history/delete/' . $h['id']) ?>" method="POST" class="d-inline">
                                            <button type="button" class="btn btn-danger btn-sm shadow-sm" title="Hapus Histori" onclick="confirmDelete('<?= $h['id'] ?>', '<?= date('d M Y', strtotime($h['tanggal_hitung'])) ?>')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        
                        <?php if(empty($histories)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fas fa-folder-open fa-3x mb-3 opacity-50"></i>
                                    <p>Belum ada riwayat perhitungan yang tersimpan.</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-4 d-flex justify-content-end">
                <?= $pager->links('history', 'default_full') ?>
            </div>

        </div>
    </div>
</div>

<?= $this->section('scripts') ?>
<script>
function confirmDelete(id, tanggal) {
    Swal.fire({
        title: 'Yakin?', 
        text: 'Hapus histori eksekusi tanggal ' + tanggal + ' ini? Data tidak bisa dikembalikan.', 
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
function confirmDeleteAll() {
    Swal.fire({
        title: 'PERINGATAN KRITIS!', 
        text: 'Apakah Anda yakin ingin menghapus SELURUH riwayat perhitungan? Data yang dihapus tidak dapat dikembalikan.', 
        icon: 'error',
        showCancelButton: true, 
        confirmButtonColor: '#ef4444', 
        confirmButtonText: 'Hapus SEMUA!'
    }).then((result) => { 
        if(result.isConfirmed) { 
            document.getElementById('form-hapus-semua').submit(); 
        } 
    });
}
</script>
<?= $this->endSection() ?>
<?= $this->endSection() ?>