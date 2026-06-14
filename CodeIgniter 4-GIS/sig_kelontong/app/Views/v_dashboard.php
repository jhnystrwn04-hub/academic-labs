<style>
  .dashboard-welcome {
    background: linear-gradient(135deg, #1a9e5c 0%, #0d9488 100%);
    border-radius: 14px;
    padding: 20px 24px;
    color: #fff;
    margin-bottom: 16px;
    position: relative;
    overflow: hidden;
  }
  .dashboard-welcome::after {
    content: '';
    position: absolute;
    right: -40px; top: -40px;
    width: 160px; height: 160px;
    border-radius: 50%;
    background: rgba(255,255,255,0.06);
  }
  .dashboard-welcome h2 { font-weight: 700; font-size: 19px; margin: 0 0 3px; }
  .dashboard-welcome p  { margin: 0; opacity: 0.85; font-size: 13px; }

  .stat-card {
    background: #fff;
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: center;
    gap: 14px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    transition: transform 0.2s, box-shadow 0.2s;
    margin-bottom: 14px;
  }
  .stat-card:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,0,0,0.09); }
  .stat-icon {
    width: 46px; height: 46px;
    border-radius: 11px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px; color: #fff; flex-shrink: 0;
  }
  .stat-label { font-size: 11.5px; color: #6b7280; font-weight: 500; margin-bottom: 1px; }
  .stat-value { font-size: 24px; font-weight: 700; color: #1f2937; line-height: 1; }

  /* Carousel Card */
  .carousel-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    overflow: hidden;
  }
  .carousel-card .card-header-custom {
    padding: 12px 16px;
    border-bottom: 1px solid #f3f4f6;
    display: flex; align-items: center; justify-content: space-between;
  }
  .carousel-card .card-header-custom h5 {
    font-weight: 600; font-size: 14px; color: #1f2937; margin: 0;
  }

  .lokasi-slide {
    cursor: pointer;
    transition: opacity 0.2s;
  }
  .lokasi-slide:hover { opacity: 0.92; }

  .lokasi-slide .slide-img {
    width: 100%; height: 200px;
    object-fit: cover;
  }
  .lokasi-slide .slide-info {
    padding: 14px 16px 16px;
  }
  .lokasi-slide .slide-name {
    font-weight: 700; font-size: 15px; color: #1f2937;
    margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  }
  .lokasi-slide .slide-addr {
    font-size: 12px; color: #6b7280; margin-bottom: 8px;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
  }
  .slide-meta { display: flex; align-items: center; gap: 6px; font-size: 11px; color: #9ca3af; }
  .slide-badge {
    display: inline-block; padding: 2px 8px;
    border-radius: 20px; font-size: 10px; font-weight: 600;
    background: #eff6ff; color: #3563e9;
  }

  /* Map Card */
  .map-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 2px 16px rgba(0,0,0,0.06);
    overflow: hidden;
    height: 100%;
  }
  .map-card .card-header-custom {
    padding: 16px 20px;
    border-bottom: 1px solid #f3f4f6;
    display: flex; align-items: center; gap: 10px;
  }
  .map-card .card-header-custom h5 { font-weight: 600; font-size: 15px; color: #1f2937; margin: 0; }
  .map-placeholder {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    height: 380px; color: #9ca3af; gap: 10px;
    background: #f9fafb;
  }
  .map-placeholder i { font-size: 40px; opacity: 0.4; }
  .map-placeholder p { font-size: 13px; margin: 0; }
  #detail-map { width: 100%; height: 380px; }

  /* Carousel controls */
  .carousel-nav { display: flex; gap: 6px; }
  .carousel-nav button {
    width: 28px; height: 28px; border-radius: 6px; border: none;
    background: #f3f4f6; color: #374151; font-size: 12px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: background 0.15s;
  }
  .carousel-nav button:hover { background: #e5e7eb; }

  /* Active slide highlight */
  .lokasi-slide.is-active { box-shadow: 0 0 0 2px #3563e9; border-radius: 10px; }
</style>

<!-- Welcome Banner -->
<div class="dashboard-welcome">
  <h2><i class="fas fa-hand-wave mr-2" style="opacity:0.9;"></i>Selamat datang, <?= session('nama') ?>!</h2>
  <p>Login sebagai <strong><?= ucfirst(session('role')) ?></strong> &mdash; GIS Toko Kelontong, Kisaran &amp; Tanjungbalai</p>
</div>

<!-- Stat Cards -->
<div class="row">
  <div class="col-lg-4 col-md-6">
    <div class="stat-card">
      <div class="stat-icon" style="background: linear-gradient(135deg,#3563e9,#6366f1);">
        <i class="fas fa-store"></i>
      </div>
      <div>
        <div class="stat-label">Total Toko Kelontong</div>
        <div class="stat-value"><?= $totalLokasi ?></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4 col-md-6">
    <div class="stat-card">
      <div class="stat-icon" style="background: linear-gradient(135deg,#10b981,#059669);">
        <i class="fas fa-map-marker-alt"></i>
      </div>
      <div>
        <div class="stat-label">Wilayah Kisaran</div>
        <div class="stat-value"><?= $totalKisaran ?></div>
      </div>
    </div>
  </div>
  <div class="col-lg-4 col-md-6">
    <div class="stat-card">
      <div class="stat-icon" style="background: linear-gradient(135deg,#f59e0b,#d97706);">
        <i class="fas fa-map-pin"></i>
      </div>
      <div>
        <div class="stat-label">Wilayah Tanjungbalai</div>
        <div class="stat-value"><?= $totalTanjungbalai ?></div>
      </div>
    </div>
  </div>
</div>

<!-- Main Dashboard: Carousel + Map -->
<div class="row no-gutters" style="gap:0; margin-top:10px;">
  <!-- Card 1: Carousel Foto & Lokasi -->
  <div class="col-lg-5" style="padding-right:10px; margin-bottom:14px;">
    <div class="carousel-card h-100">
      <div class="card-header-custom">
        <h5><i class="fas fa-images mr-2 text-primary"></i>Galeri Toko</h5>
        <div class="carousel-nav">
          <button id="prev-slide"><i class="fas fa-chevron-left"></i></button>
          <button id="next-slide"><i class="fas fa-chevron-right"></i></button>
        </div>
      </div>
      <div id="lokasi-carousel" style="overflow: hidden; position: relative;">
        <?php if (!empty($lokasi)): ?>
          <?php foreach ($lokasi as $i => $row):
            $wilayah = ($row['latitude'] > 2.97) ? 'Kisaran' : 'Tanjungbalai';
          ?>
          <div class="lokasi-slide <?= $i === 0 ? 'is-active' : '' ?>"
               id="slide-<?= $i ?>"
               data-index="<?= $i ?>"
               data-lat="<?= $row['latitude'] ?>"
               data-lng="<?= $row['longitude'] ?>"
               data-nama="<?= esc($row['nama_lokasi']) ?>"
               data-alamat="<?= esc($row['alamat_lokasi']) ?>"
               style="<?= $i !== 0 ? 'display:none;' : '' ?>">
            <img class="slide-img"
                 src="<?= base_url('foto/' . $row['foto_lokasi']) ?>"
                 onerror="this.onerror=null;this.src='<?= base_url('foto/default.jpg') ?>';"
                 alt="<?= esc($row['nama_lokasi']) ?>">
            <div class="slide-info">
              <div class="slide-name"><?= esc($row['nama_lokasi']) ?></div>
              <div class="slide-addr"><i class="fas fa-map-marker-alt text-danger mr-1"></i><?= esc($row['alamat_lokasi']) ?></div>
              <div class="d-flex align-items-center justify-content-between">
                <div class="slide-meta">
                  <i class="far fa-clock"></i><?= esc($row['jam_buka']) ?>
                </div>
                <span class="slide-badge"><?= $wilayah ?></span>
              </div>
              <div class="slide-meta mt-1">
                <i class="fas fa-phone"></i><?= esc($row['no_telepon']) ?>
                &nbsp;|&nbsp;
                <i class="fas fa-globe"></i><?= $row['latitude'] ?>, <?= $row['longitude'] ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
          <!-- Dots indicator -->
          <div class="d-flex justify-content-center align-items-center py-2 gap-1" id="slide-dots" style="gap:5px;">
            <?php foreach ($lokasi as $i => $row): ?>
              <span class="slide-dot"
                    data-index="<?= $i ?>"
                    style="display:inline-block; width:<?= $i===0?'18':'7' ?>px; height:7px;
                           border-radius:4px; background:<?= $i===0?'#3563e9':'#d1d5db' ?>;
                           cursor:pointer; transition:all 0.25s;">
              </span>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="text-center py-5 text-muted">
            <i class="fas fa-store fa-3x mb-3" style="opacity:0.3;"></i>
            <p>Belum ada data toko</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Card 2: Mini Map lokasi yang dipilih -->
  <div class="col-lg-7" style="margin-bottom:14px;">
    <div class="map-card">
      <div class="card-header-custom">
        <i class="fas fa-map-marked-alt text-primary" style="font-size:16px;"></i>
        <h5 id="map-title">Klik kartu toko untuk melihat lokasi</h5>
      </div>
      <div id="map-container">
        <div id="detail-map" style="width: 100%; height: 380px;"></div>
      </div>
    </div>
  </div>
</div>

<script>
$(document).ready(function() {
  // ===== CAROUSEL LOGIC =====
  var totalSlides = <?= count($lokasi) ?>;
  var currentIdx = 0;
  var detailMap = null;
  var allMarkers = [];

  // Init map with all markers
  if (totalSlides > 0) {
    // Cari center dari semua lokasi
    detailMap = L.map('detail-map').setView([2.9751, 99.7140], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap'
    }).addTo(detailMap);

    <?php foreach ($lokasi as $idx => $row): ?>
      var marker_<?= $idx ?> = L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>]).addTo(detailMap);
      marker_<?= $idx ?>.bindPopup('<strong><?= esc($row['nama_lokasi']) ?></strong><br><small><?= esc($row['alamat_lokasi']) ?></small>');
      allMarkers.push(marker_<?= $idx ?>);
      
      // Jika marker di klik di peta, update slide carousel
      marker_<?= $idx ?>.on('click', function() {
          goToSlide(<?= $idx ?>, false); // false = jangan zoom lagi ke peta
      });
    <?php endforeach; ?>
  } else {
      // Peta kosong jika tidak ada data
      $('#detail-map').html('<div class="d-flex align-items-center justify-content-center h-100 text-muted"><p>Belum ada data lokasi</p></div>');
  }

  function goToSlide(idx, updateMap = true) {
    if (totalSlides === 0) return;
    if (idx < 0) idx = totalSlides - 1;
    if (idx >= totalSlides) idx = 0;

    // Hide all, show target
    $('.lokasi-slide').hide().removeClass('is-active');
    $('#slide-' + idx).show().addClass('is-active');

    // Update dots
    $('.slide-dot').each(function(i) {
      if (i === idx) {
        $(this).css({ width: '18px', background: '#3563e9' });
      } else {
        $(this).css({ width: '7px', background: '#d1d5db' });
      }
    });

    currentIdx = idx;
    var $slide = $('#slide-' + idx);
    var nama = $slide.data('nama');
    $('#map-title').text(nama);

    if (updateMap && detailMap && allMarkers[idx]) {
      var lat = parseFloat($slide.data('lat'));
      var lng = parseFloat($slide.data('lng'));
      detailMap.flyTo([lat, lng], 16, { animate: true, duration: 1.5 });
      allMarkers[idx].openPopup();
    }
  }

  // Prev / Next buttons
  $('#prev-slide').on('click', function() { goToSlide(currentIdx - 1); });
  $('#next-slide').on('click', function() { goToSlide(currentIdx + 1); });

  // Dot click
  $(document).on('click', '.slide-dot', function() {
    goToSlide(parseInt($(this).data('index')));
  });

  // Click on slide card
  $(document).on('click', '.lokasi-slide', function() {
    goToSlide(parseInt($(this).data('index')));
  });

  // Show first slide on load if data exists
  if (totalSlides > 0) {
    goToSlide(0, false); // Tampilkan info slide pertama, tapi tidak perlu zoom close-up
    // Adjust map to fit all markers
    var group = new L.featureGroup(allMarkers);
    detailMap.fitBounds(group.getBounds(), { padding: [20, 20] });
  }
});
</script>