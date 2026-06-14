<!-- ============================================================
     LAPORAN DATA TOKO KELONTONG
     v_laporan.php — screen view + print/pdf
============================================================ -->

<style>
  /* Print styles */
  @media print {
    @page { size: landscape; margin: 15mm; }
    .no-print, .no-print * { display: none !important; }
    .main-sidebar, .main-navbar, .navbar-bg, .main-footer,
    nav, footer, .section-header { display: none !important; }
    .main-content { margin: 0 !important; width: 100% !important; }
    .section-body { padding: 0 !important; width: 100% !important; }
    body { font-size: 11px; background: #fff !important; width: 100% !important; margin: 0 !important; padding: 0 !important; }
    .laporan-wrapper { max-width: 100% !important; padding: 0 !important; }
    .laporan-card { box-shadow: none !important; border-radius: 0 !important; }
    .laporan-header { border-radius: 0 !important; }
    .tbl-laporan th { background: #1a9e5c !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
    .tbl-laporan tr:nth-child(even) td { background: #f0fdf4 !important; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
  }

  /* Screen styles */
  .laporan-wrapper { max-width: 1100px; margin: 0 auto; }

  .laporan-actions {
    display: flex; gap: 8px; margin-bottom: 20px; flex-wrap: wrap;
  }

  .btn-action {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px;
    padding: 7px 18px !important;
    border-radius: 8px !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    cursor: pointer;
    border: 1.5px solid;
    text-decoration: none !important;
    transition: all 0.18s;
    line-height: 1.4 !important;
    white-space: nowrap;
  }

  .btn-action:hover { transform: translateY(-1px); text-decoration: none !important; }

  .btn-back  { border-color: #d1d5db !important; color: #374151 !important; background: #fff !important; }
  .btn-back:hover { background: #f3f4f6 !important; color: #111 !important; }
  .btn-print { border-color: #0d9488 !important; color: #0d9488 !important; background: #fff !important; }
  .btn-print:hover { background: #f0fdfa !important; }
  .btn-pdf   { border-color: #dc2626 !important; color: #dc2626 !important; background: #fff !important; }
  .btn-pdf:hover { background: #fef2f2 !important; }
  .btn-excel { border-color: #16a34a !important; color: #16a34a !important; background: #fff !important; }
  .btn-excel:hover { background: #f0fdf4 !important; }

  /* Laporan card */
  .laporan-card {
    background: #fff;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 24px rgba(0,0,0,0.08);
  }

  /* Professional header */
  .laporan-header {
    background: linear-gradient(135deg, #1a9e5c 0%, #0d9488 100%);
    padding: 24px 32px 20px;
    color: #fff;
    display: flex; align-items: center; justify-content: space-between;
  }

  .laporan-header-left {}
  .laporan-header-icon {
    width: 48px; height: 48px; border-radius: 12px;
    background: rgba(255,255,255,0.15);
    display: flex; align-items: center; justify-content: center;
    font-size: 20px; color: #fff; flex-shrink: 0;
  }

  .laporan-title { font-size: 18px; font-weight: 800; margin: 0 0 2px; letter-spacing: -0.3px; }
  .laporan-subtitle { font-size: 12.5px; opacity: 0.85; margin: 0 0 2px; }
  .laporan-date { font-size: 11.5px; opacity: 0.65; margin: 0; }

  .laporan-stats {
    display: flex; gap: 24px;
  }

  .laporan-stat {
    text-align: right;
  }

  .laporan-stat .val { font-size: 26px; font-weight: 800; line-height: 1; }
  .laporan-stat .lbl { font-size: 10.5px; opacity: 0.7; }

  /* Table */
  .laporan-body { padding: 0; }

  .tbl-laporan {
    width: 100%; border-collapse: collapse;
    font-size: 12.5px; font-family: 'Inter', Arial, sans-serif;
  }

  .tbl-laporan thead tr th {
    background: #1a9e5c;
    color: #fff;
    padding: 11px 14px;
    font-weight: 700;
    font-size: 11.5px;
    letter-spacing: 0.3px;
    text-align: left;
    white-space: nowrap;
  }

  .tbl-laporan thead tr th:first-child { text-align: center; width: 48px; border-radius: 0; }

  .tbl-laporan tbody tr { transition: background 0.12s; }
  .tbl-laporan tbody tr:nth-child(even) td { background: #f9fffe; }
  .tbl-laporan tbody tr:hover td { background: #f0fdf4; }

  .tbl-laporan td {
    padding: 10px 14px;
    border-bottom: 1px solid #f0f4f0;
    color: #1f2937;
    vertical-align: middle;
  }

  .tbl-laporan td:first-child { text-align: center; color: #6b7280; font-weight: 600; }

  .tbl-laporan tfoot td {
    background: #f0fdf4;
    font-weight: 700;
    color: #1a9e5c;
    padding: 12px 14px;
    font-size: 12.5px;
    border-top: 2px solid #d1fae5;
  }

  .wilayah-badge {
    display: inline-block; padding: 2px 8px; border-radius: 20px;
    font-size: 10.5px; font-weight: 600;
    background: #d1fae5; color: #065f46;
  }

  /* Laporan footer (screen only) */
  .laporan-footer-bar {
    padding: 14px 24px; background: #f9fafb;
    border-top: 1px solid #f0f0f0;
    display: flex; align-items: center; justify-content: space-between;
    font-size: 12px; color: #6b7280;
  }
</style>

<div class="laporan-wrapper">

  <!-- Action Buttons (hidden in PDF) -->
  <?php if (!isset($isPdf) || !$isPdf): ?>
  <div class="laporan-actions no-print">
    <a href="<?= base_url('Lokasi') ?>" class="btn-action btn-back">
      <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <button onclick="window.print()" class="btn-action btn-print">
      <i class="fas fa-print"></i> Cetak
    </button>
    <a href="<?= base_url('Lokasi/exportPDF') ?>" class="btn-action btn-pdf" target="_blank">
      <i class="fas fa-file-pdf"></i> Export PDF
    </a>
    <a href="<?= base_url('Lokasi/exportExcel') ?>" class="btn-action btn-excel">
      <i class="fas fa-file-excel"></i> Export Excel
    </a>
  </div>
  <?php endif; ?>

  <div class="laporan-card">
    <!-- Professional Header -->
    <div class="laporan-header">
      <div class="laporan-header-left">
        <div class="d-flex align-items-center gap-3" style="gap:14px; margin-bottom:10px;">
          <div class="laporan-header-icon"><i class="fas fa-store"></i></div>
          <div>
            <h3 class="laporan-title">LAPORAN DATA TOKO KELONTONG</h3>
            <p class="laporan-subtitle">Wilayah Kisaran dan Tanjungbalai, Sumatera Utara</p>
          </div>
        </div>
        <p class="laporan-date">
          <i class="fas fa-calendar-alt mr-1"></i>Dicetak: <?= date('d F Y, H:i') ?> WIB
        </p>
      </div>
      <div class="laporan-stats">
        <?php
          $jumlahKisaran      = 0;
          $jumlahTanjungbalai = 0;
          foreach ($lokasi as $r) {
            if ($r['latitude'] > 2.97) $jumlahKisaran++;
            else $jumlahTanjungbalai++;
          }
        ?>
        <div class="laporan-stat">
          <div class="val"><?= count($lokasi) ?></div>
          <div class="lbl">Total Toko</div>
        </div>
        <div class="laporan-stat">
          <div class="val"><?= $jumlahKisaran ?></div>
          <div class="lbl">Kisaran</div>
        </div>
        <div class="laporan-stat">
          <div class="val"><?= $jumlahTanjungbalai ?></div>
          <div class="lbl">Tanjungbalai</div>
        </div>
      </div>
    </div>

    <!-- Table -->
    <div class="laporan-body">
      <table class="tbl-laporan">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Toko Kelontong</th>
            <th>Alamat</th>
            <th>Jam Buka</th>
            <th>No. Telepon</th>
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Wilayah</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($lokasi)): ?>
            <tr><td colspan="8" style="text-align:center;padding:24px;color:#9ca3af;">Tidak ada data tersedia</td></tr>
          <?php else: ?>
            <?php $no = 1; foreach ($lokasi as $row):
              $wil = ($row['latitude'] > 2.97) ? 'Kisaran' : 'Tanjungbalai';
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td style="font-weight:600;"><?= esc($row['nama_lokasi']) ?></td>
              <td><?= esc($row['alamat_lokasi']) ?></td>
              <td><?= esc($row['jam_buka']) ?></td>
              <td><?= esc($row['no_telepon']) ?></td>
              <td style="font-family:monospace;font-size:11px;"><?= $row['latitude'] ?></td>
              <td style="font-family:monospace;font-size:11px;"><?= $row['longitude'] ?></td>
              <td><span class="wilayah-badge"><?= $wil ?></span></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="8">
              <i class="fas fa-check-circle mr-1"></i>
              Total <?= count($lokasi) ?> toko kelontong —
              Kisaran: <?= $jumlahKisaran ?> toko &nbsp;|&nbsp;
              Tanjungbalai: <?= $jumlahTanjungbalai ?> toko
            </td>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Footer bar (screen only) -->
    <?php if (!isset($isPdf) || !$isPdf): ?>
    <div class="laporan-footer-bar no-print">
      <span><i class="fas fa-info-circle mr-1"></i>Sistem GIS Toko Kelontong — Kisaran &amp; Tanjungbalai</span>
      <span>Data per <?= date('d F Y') ?></span>
    </div>
    <?php endif; ?>
  </div>
</div>
