<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3">
    <div class="col-md-12">
        <a href="<?= base_url('history') ?>" class="btn btn-light shadow-sm font-weight-bold" style="border-radius: 8px;">
            <i class="fa fa-arrow-left mr-2"></i> Kembali ke Riwayat
        </a>
    </div>
</div>

<div class="card border-0 shadow-sm mb-4" style="border-radius: 12px; overflow: hidden;">
    <div class="card-header bg-indigo text-white border-0 pt-4 pb-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="font-weight-bold mb-1">Detail Riwayat WP #<?= $history['id'] ?></h5>
            <p class="mb-0 text-white-50 small"><i class="fa fa-calendar-alt mr-1"></i> <?= date('d F Y, H:i:s', strtotime($history['tanggal_hitung'])) ?></p>
        </div>
        <a href="<?= base_url('history/export/'.$history['id']) ?>" class="btn btn-light text-danger shadow-sm font-weight-bold" style="border-radius: 8px;">
            <i class="fa fa-file-pdf mr-1"></i> Export PDF
        </a>
    </div>
    
    <div class="card-body bg-light border-bottom">
        <div class="row text-center">
            <div class="col-md-4 border-right">
                <span class="text-muted d-block small font-weight-bold">JUMLAH ALTERNATIF</span>
                <span class="font-weight-bold text-dark" style="font-size: 1.5rem;"><?= $history['jumlah_alternatif'] ?></span>
            </div>
            <div class="col-md-4 border-right">
                <span class="text-muted d-block small font-weight-bold">JUMLAH KRITERIA</span>
                <span class="font-weight-bold text-dark" style="font-size: 1.5rem;"><?= $history['jumlah_kriteria'] ?></span>
            </div>
            <div class="col-md-4">
                <span class="text-muted d-block small font-weight-bold">KETERANGAN</span>
                <span class="font-weight-bold text-dark" style="font-size: 1.2rem;"><?= esc($history['keterangan']) ?></span>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table mb-0 text-center align-middle" style="font-size: 1.05rem;">
                <thead class="bg-white text-dark">
                    <tr>
                        <th class="py-3 border-bottom-0">RANKING</th>
                        <th class="py-3 border-bottom-0">KODE</th>
                        <th class="py-3 border-bottom-0 text-left">NAMA PUPUK</th>
                        <th class="py-3 border-bottom-0">NILAI PREFERENSI (V)</th>
                        <th class="py-3 border-bottom-0">KATEGORI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($ranking as $r): 
                        $rank = $r['ranking'];
                        $bgClass = ''; 
                        $borderLeft = ''; 
                        $badgeMedal = '';
                        
                        if ($rank == 1) {
                            $bgClass = 'background: linear-gradient(to right, #dcfce7, #bbf7d0);';
                            $borderLeft = 'border-left: 5px solid #22c55e;';
                            $badgeMedal = '<span style="font-size:1.8rem;">🥇</span> <span class="badge badge-success px-2 py-1 ml-1 shadow-sm" style="border-radius:50%;font-size:1rem;">1</span>';
                        } elseif ($rank == 2) {
                            $bgClass = 'background: linear-gradient(to right, #f8fafc, #e2e8f0);';
                            $borderLeft = 'border-left: 5px solid #94a3b8;';
                            $badgeMedal = '<span style="font-size:1.8rem;">🥈</span> <span class="badge badge-secondary px-2 py-1 ml-1 shadow-sm" style="border-radius:50%;font-size:1rem;">2</span>';
                        } elseif ($rank == 3) {
                            $bgClass = 'background: linear-gradient(to right, #ffedd5, #fed7aa);';
                            $borderLeft = 'border-left: 5px solid #b45309;';
                            $badgeMedal = '<span style="font-size:1.8rem;">🥉</span> <span class="badge px-2 py-1 ml-1 shadow-sm text-white" style="background-color:#b45309; border-radius:50%;font-size:1rem;">3</span>';
                        } else {
                            $bgClass = 'background: #ffffff;';
                            $borderLeft = 'border-left: 5px solid #e2e8f0;';
                            $badgeMedal = '<span class="badge badge-light border px-2 py-1 shadow-sm" style="border-radius:50%;font-size:1rem;">'.$rank.'</span>';
                        }

                        $valV = (float)$r['nilai_preferensi'];
                        $catBadge = $valV > 0.13 ? '<span class="badge badge-success px-2 py-1">Sangat Direkomendasikan</span>' : ($valV > 0.10 ? '<span class="badge badge-primary px-2 py-1">Direkomendasikan</span>' : '<span class="badge badge-secondary px-2 py-1">Biasa</span>');
                    ?>
                    <tr style="<?= $bgClass ?> <?= $borderLeft ?>">
                        <td class="align-middle"><?= $badgeMedal ?></td>
                        <td class="align-middle font-weight-bold text-muted"><?= esc($r['kode_pupuk']) ?></td>
                        <td class="align-middle text-left font-weight-bold text-dark"><?= esc($r['nama_pupuk']) ?></td>
                        <td class="align-middle">
                            <span class="font-weight-bold text-indigo" style="font-size: 1.2rem;"><?= number_format($valV, 4) ?></span>
                        </td>
                        <td class="align-middle"><?= $catBadge ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?= $this->endSection() ?>