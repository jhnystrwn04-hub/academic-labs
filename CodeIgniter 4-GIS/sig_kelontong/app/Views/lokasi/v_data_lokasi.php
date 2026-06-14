<style>
  .search-live-wrap { position: relative; }
  .search-live-input {
    border-radius: 8px !important;
    border: 1.5px solid #e5e7eb !important;
    padding: 8px 60px 8px 12px !important;
    font-size: 13px !important;
    transition: border-color 0.2s, box-shadow 0.2s !important;
  }
  .search-live-input:focus {
    border-color: #1a9e5c !important;
    box-shadow: 0 0 0 3px rgba(26,158,92,0.12) !important;
  }
  .search-clear-btn {
    position: absolute; right: 8px; top: 50%; transform: translateY(-50%);
    background: none; border: none; color: #9ca3af; cursor: pointer;
    font-size: 13px; padding: 2px; display: none; transition: color 0.15s;
  }
  .search-clear-btn:hover { color: #374151; }
  .search-live-spinner {
    position: absolute; right: 30px; top: 50%; transform: translateY(-50%);
    width: 13px; height: 13px;
    border: 2px solid #e5e7eb; border-top-color: #1a9e5c;
    border-radius: 50%; animation: spin2 0.6s linear infinite; display: none;
  }
  @keyframes spin2 { to { transform: translateY(-50%) rotate(360deg); } }

  .tabel-lokasi thead th {
    background: #f0fdf4 !important; color: #14532d !important;
    font-size: 12px !important; font-weight: 700 !important;
    border-bottom: 2px solid #d1fae5 !important;
    white-space: nowrap;
  }
  .tabel-lokasi tbody tr { transition: background 0.12s; }
  .tabel-lokasi tbody tr:hover td { background: #f0fdf4; }

  .badge-kisaran { background: #d1fae5; color: #065f46; padding: 2px 8px; border-radius: 20px; font-size: 10.5px; font-weight: 600; }
  .badge-tanjung { background: #fef9c3; color: #854d0e; padding: 2px 8px; border-radius: 20px; font-size: 10.5px; font-weight: 600; }
</style>

<div class="card" style="border-radius:14px; box-shadow:0 2px 16px rgba(0,0,0,0.07);">
  <!-- Card Header -->
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap" style="gap:8px; padding:14px 16px;">
    <h4 style="font-size:15px; font-weight:700; margin:0; color:#1f2937;">
      <i class="fas fa-store mr-2 text-success"></i>Data Toko Kelontong
      <span id="count-badge" style="background:#d1fae5; color:#065f46; padding:1px 10px; border-radius:20px; font-size:11px; font-weight:600; margin-left:6px;">
        <?= count($lokasi) ?>
      </span>
    </h4>

    <div class="d-flex align-items-center flex-wrap" style="gap:8px;">
      <!-- Live Search -->
      <div class="search-live-wrap" style="width:260px;">
        <input type="text" id="live-search-input" class="form-control search-live-input"
               placeholder="🔍 Cari toko atau alamat..."
               value="<?= isset($search) ? esc($search) : '' ?>"
               autocomplete="off">
        <div class="search-live-spinner" id="live-spinner"></div>
        <button class="search-clear-btn" id="search-clear-btn" title="Hapus"><i class="fas fa-times"></i></button>
      </div>

      <?php if (session('role') == 'admin'): ?>
      <a href="<?= base_url('Lokasi/inputLokasi') ?>" class="btn btn-sm btn-primary" style="border-radius:7px;">
        <i class="fas fa-plus"></i> Tambah
      </a>
      <a href="<?= base_url('Lokasi/laporan') ?>" class="btn btn-sm btn-outline-secondary" style="border-radius:7px;">
        <i class="fas fa-file-alt"></i> Laporan
      </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Search result info bar -->
  <div id="search-info" style="display:<?= !empty($search) ? 'block' : 'none' ?>; padding:7px 16px; background:#f0fdf4; border-bottom:1px solid #d1fae5; font-size:12px; color:#15803d;">
    <i class="fas fa-filter mr-1"></i>
    Filter: <strong id="search-term">"<?= esc($search ?? '') ?>"</strong>
    &nbsp;—&nbsp;<a href="<?= base_url('Lokasi') ?>" style="color:#15803d; font-weight:600;">Tampilkan semua</a>
  </div>

  <div class="card-body" style="padding:12px 16px;">
    <div class="table-responsive">
      <table class="table table-bordered tabel-lokasi" id="tabel-lokasi" style="font-size:13px; margin-bottom:0;">
        <thead>
          <tr>
            <th style="width:44px; text-align:center;">No</th>
            <th>Informasi Toko</th>
            <th style="width:160px;">Kontak & Waktu</th>
            <th style="width:90px; text-align:center;">Wilayah</th>
            <th style="width:80px; text-align:center;">Foto</th>
            <th style="width:110px; text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody id="tabel-body">
          <?php
          $no = 1;
          if (!empty($lokasi) && is_array($lokasi)):
            foreach ($lokasi as $row):
              $wil = ($row['latitude'] > 2.97) ? 'Kisaran' : 'Tanjungbalai';
              $wilClass = ($wil == 'Kisaran') ? 'badge-kisaran' : 'badge-tanjung';
          ?>
          <tr>
            <td style="text-align:center; color:#6b7280; vertical-align:middle;"><?= $no++ ?></td>
            <td style="vertical-align:middle;">
              <div style="font-weight:600; color:#1f2937; margin-bottom:2px;"><?= esc($row['nama_lokasi']) ?></div>
              <div style="color:#6b7280; font-size:12px; line-height:1.3;"><i class="fas fa-map-marker-alt text-danger mr-1" style="font-size:10px;"></i><?= esc($row['alamat_lokasi']) ?></div>
            </td>
            <td style="vertical-align:middle;">
              <div style="font-size:12px; color:#4b5563; margin-bottom:4px;"><i class="far fa-clock mr-1" style="color:#10b981;"></i><?= esc($row['jam_buka']) ?: '—' ?></div>
              <div style="font-size:12px; color:#4b5563;"><i class="fas fa-phone-alt mr-1" style="color:#3b82f6;"></i><?= esc($row['no_telepon']) ?: '—' ?></div>
            </td>
            <td style="text-align:center; vertical-align:middle;"><span class="<?= $wilClass ?>"><?= $wil ?></span></td>
            <td style="text-align:center; vertical-align:middle;">
              <img src="<?= base_url('foto/' . $row['foto_lokasi']) ?>" width="68"
                   style="border-radius:6px; object-fit:cover; aspect-ratio:4/3;"
                   onerror="this.onerror=null;this.src='<?= base_url('foto/default.jpg') ?>';">
            </td>
            <td style="text-align:center; white-space:nowrap; vertical-align:middle;">
              <a href="<?= base_url('Lokasi/detail/' . $row['id_lokasi']) ?>"
                 class="btn btn-sm btn-info" style="border-radius:6px; font-size:11px; padding:4px 9px;"
                 title="Detail">
                <i class="fas fa-eye"></i>
              </a>
              <?php if (session('role') == 'admin'): ?>
              <a href="<?= base_url('Lokasi/edit/' . $row['id_lokasi']) ?>"
                 class="btn btn-sm btn-warning" style="border-radius:6px; font-size:11px; padding:4px 9px;"
                 title="Edit">
                <i class="fas fa-edit"></i>
              </a>
              <a href="<?= base_url('Lokasi/hapus/' . $row['id_lokasi']) ?>"
                 class="btn btn-sm btn-danger" style="border-radius:6px; font-size:11px; padding:4px 9px;"
                 title="Hapus"
                 onclick="return confirm('Hapus toko <?= esc($row['nama_lokasi']) ?>?')">
                <i class="fas fa-trash"></i>
              </a>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; else: ?>
          <tr>
            <td colspan="6"
                style="text-align:center; padding:32px 16px; color:#9ca3af;">
              <i class="fas fa-store" style="font-size:28px; display:block; margin-bottom:8px; opacity:0.3;"></i>
              Data tidak ditemukan.
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-between align-items-center" style="margin-top:12px;">
      <span style="font-size:12px; color:#6b7280;">
        Menampilkan <strong><?= !empty($lokasi) ? count($lokasi) : 0 ?></strong> data
      </span>
      <?php if (isset($pager)): ?>
        <?= $pager->links('default', 'bootstrap_pagination') ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<script>
// ===== LIVE SEARCH (no click needed) =====
var liveTimer;
var searchBase = '<?= base_url('Lokasi/searchAjax') ?>';
var lokasiBase = '<?= base_url('Lokasi') ?>';
var isAdmin    = <?= session('role') == 'admin' ? 'true' : 'false' ?>;

var $input   = $('#live-search-input');
var $spinner = $('#live-spinner');
var $clear   = $('#search-clear-btn');
var $info    = $('#search-info');
var $term    = $('#search-term');

// Init
if ($input.val().length > 0) $clear.show();

$input.on('input', function() {
  var q = $(this).val().trim();
  clearTimeout(liveTimer);
  $clear.toggle(q.length > 0);

  if (q.length === 0) {
    window.location.href = lokasiBase;
    return;
  }
  if (q.length < 2) return;

  $spinner.show();
  liveTimer = setTimeout(function() {
    $.getJSON(searchBase, { q: q }, function(data) {
      $spinner.hide();
      renderRows(data, q);
    }).fail(function() { $spinner.hide(); });
  }, 320);
});

function renderRows(data, q) {
  var cols = 6;
  var html = '';

  if (data.length === 0) {
    html = '<tr><td colspan="' + cols + '" style="text-align:center;padding:32px;color:#9ca3af;">'
         + '<i class="fas fa-search" style="font-size:24px;display:block;margin-bottom:8px;opacity:0.3;"></i>'
         + 'Tidak ada hasil untuk "<strong>' + q + '</strong>"</td></tr>';
  } else {
    $.each(data, function(i, row) {
      var wil = (parseFloat(row.latitude) > 2.97) ? 'Kisaran' : 'Tanjungbalai';
      var cls = (wil === 'Kisaran') ? 'badge-kisaran' : 'badge-tanjung';
      var jam = row.jam_buka || '—';
      var tel = row.no_telepon || '—';
      
      html += '<tr>';
      html += '<td style="text-align:center;color:#6b7280;vertical-align:middle;">' + (i + 1) + '</td>';
      html += '<td style="vertical-align:middle;"><div style="font-weight:600;color:#1f2937;margin-bottom:2px;">' + row.nama_lokasi + '</div><div style="color:#6b7280;font-size:12px;line-height:1.3;"><i class="fas fa-map-marker-alt text-danger mr-1" style="font-size:10px;"></i>' + row.alamat_lokasi + '</div></td>';
      html += '<td style="vertical-align:middle;"><div style="font-size:12px;color:#4b5563;margin-bottom:4px;"><i class="far fa-clock mr-1" style="color:#10b981;"></i>' + jam + '</div><div style="font-size:12px;color:#4b5563;"><i class="fas fa-phone-alt mr-1" style="color:#3b82f6;"></i>' + tel + '</div></td>';
      html += '<td style="text-align:center;vertical-align:middle;"><span class="' + cls + '">' + wil + '</span></td>';
      html += '<td style="text-align:center;vertical-align:middle;"><span style="color:#9ca3af;font-size:11px;">—</span></td>';
      
      html += '<td style="text-align:center;white-space:nowrap;vertical-align:middle;">'
            + '<a href="<?= base_url('Lokasi/detail/') ?>' + row.id_lokasi + '" class="btn btn-sm btn-info" style="border-radius:6px;font-size:11px;padding:4px 9px;" title="Detail"><i class="fas fa-eye"></i></a> ';
            
      if (isAdmin) {
        html += '<a href="<?= base_url('Lokasi/edit/') ?>' + row.id_lokasi + '" class="btn btn-sm btn-warning" style="border-radius:6px;font-size:11px;padding:4px 9px;" title="Edit"><i class="fas fa-edit"></i></a> '
              + '<a href="<?= base_url('Lokasi/hapus/') ?>' + row.id_lokasi + '" class="btn btn-sm btn-danger" style="border-radius:6px;font-size:11px;padding:4px 9px;" title="Hapus" onclick="return confirm(\'Hapus?\')"><i class="fas fa-trash"></i></a>';
      }
      html += '</td>';
      html += '</tr>';
    });
  }

  $('#tabel-body').html(html);
  $('#count-badge').text(data.length);
  $info.show();
  $term.text('"' + q + '"');
}

$clear.on('click', function() {
  window.location.href = lokasiBase;
});
</script>