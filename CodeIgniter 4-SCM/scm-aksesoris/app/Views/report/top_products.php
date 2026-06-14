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
    .rank-badge-gold {
        background: #fbbf24;
        color: #0f172a;
        padding: 6px 12px;
        border-radius: 40px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .rank-badge-default {
        background: #f1f5f9;
        color: #475569;
        padding: 6px 12px;
        border-radius: 40px;
        font-weight: 600;
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="premium-card">
            <div class="card-header-premium">
                <h5 class="fw-bold mb-0" style="color: #10b981;">
                    <i class="fas fa-trophy me-2"></i> Laporan 10 Produk Terlaris
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-premium">
                        <thead>
                            <tr>
                                <th width="80">Rank</th>
                                <th>Nama Produk</th>
                                <th class="text-center">Total Terjual</th>
                                <th class="text-end">Total Nominal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($topProducts as $key => $tp) : ?>
                                <tr>
                                    <td>
                                        <?php if ($key == 0) : ?>
                                            <span class="rank-badge-gold"><i class="fas fa-crown"></i> #1</span>
                                        <?php else : ?>
                                            <span class="rank-badge-default">#<?= $key + 1 ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold"><?= esc($tp['nama_produk']) ?></td>
                                    <td class="text-center">
                                        <span class="fw-bold fs-6"><?= $tp['total_terjual'] ?></span>
                                        <small class="text-muted"> pcs</small>
                                    </td>
                                    <td class="text-end fw-semibold">Rp <?= number_format($tp['total_nominal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($topProducts)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-chart-simple fa-2x mb-2 d-block"></i>
                                        Belum ada data penjualan untuk dianalisis.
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