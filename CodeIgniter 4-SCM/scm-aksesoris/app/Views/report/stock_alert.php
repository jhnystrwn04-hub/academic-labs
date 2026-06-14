<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    .premium-card {
        background: #fff;
        border-radius: 28px;
        box-shadow: 0 12px 30px rgba(0,0,0,0.05);
        overflow: hidden;
    }
    .card-header-premium {
        background: #fff;
        border-bottom: 1px solid #f0f2f5;
        padding: 1.2rem 1.8rem;
    }
    .alert-premium-warning {
        background: #fffbeb;
        border-left: 5px solid #f59e0b;
        border-radius: 20px;
        padding: 1rem;
        color: #b45309;
        font-weight: 500;
    }
    .table-premium thead {
        background: #f8fafd;
        border-bottom: 1px solid #eef2f8;
    }
    .table-premium th {
        font-weight: 600;
        font-size: 0.75rem;
        text-transform: uppercase;
        padding: 1rem;
    }
    .badge-stock-critical {
        background: #dc2626;
        color: white;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.8rem;
    }
    .badge-stock-empty {
        background: #0f172a;
        color: white;
        padding: 4px 12px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 0.7rem;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="premium-card">
            <div class="card-header-premium">
                <h5 class="fw-bold mb-0" style="color: #dc2626;">
                    <i class="fas fa-exclamation-triangle me-2"></i> Laporan Peringatan Stok
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="p-4">
                    <div class="alert-premium-warning">
                        <i class="fas fa-bell me-2"></i> Daftar produk di bawah ini telah mencapai atau melewati batas minimum stok. Segera lakukan pemesanan ke supplier.
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Produk</th>
                                <th class="text-center">Stok Saat Ini</th>
                                <th class="text-center">Batas Minimum</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alerts as $key => $a) : ?>
                                <tr>
                                    <td><?= $key + 1 ?></td>
                                    <td class="fw-bold"><?= esc($a['nama_produk']) ?></td>
                                    <td class="text-center">
                                        <span class="badge-stock-critical"><?= $a['stok'] ?></span>
                                    </td>
                                    <td class="text-center text-muted"><?= $a['min_stok'] ?></td>
                                    <td class="text-center">
                                        <?php if ($a['stok'] <= 0) : ?>
                                            <span class="badge-stock-empty">Habis Total</span>
                                        <?php else : ?>
                                            <span class="badge bg-warning text-dark px-3 py-1 rounded-pill">Kritis</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($alerts)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="fas fa-check-circle text-success fa-2x mb-2 d-block"></i>
                                        Luar biasa! Semua stok produk dalam kondisi aman.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>