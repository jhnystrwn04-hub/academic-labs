<style>
  .detail-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    overflow: hidden;
  }
  .detail-header {
    background: linear-gradient(135deg, #1a9e5c 0%, #0d9488 100%);
    padding: 24px 30px;
    color: #fff;
    position: relative;
  }
  .detail-title {
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 6px;
  }
  .detail-address {
    font-size: 14px;
    opacity: 0.9;
    margin: 0;
  }
  .detail-img {
    width: 100%;
    height: 350px;
    object-fit: cover;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  }
  .info-item {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 20px;
  }
  .info-icon {
    width: 42px;
    height: 42px;
    border-radius: 10px;
    background: #f0fdf4;
    color: #1a9e5c;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .info-text h6 {
    margin: 0 0 4px;
    font-size: 13px;
    color: #6b7280;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }
  .info-text p {
    margin: 0;
    font-size: 15px;
    color: #1f2937;
    font-weight: 500;
  }
  .nav-pagination {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 30px;
    background: #f9fafb;
    border-top: 1px solid #f3f4f6;
  }
  .btn-nav {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    font-weight: 600;
    font-size: 14px;
    transition: all 0.2s;
  }
  .btn-nav-prev {
    background: #fff;
    color: #374151;
    border: 1px solid #d1d5db;
  }
  .btn-nav-prev:hover {
    background: #f3f4f6;
  }
  .btn-nav-next {
    background: #1a9e5c;
    color: #fff;
    border: 1px solid #1a9e5c;
  }
  .btn-nav-next:hover {
    background: #147a46;
    color: #fff;
  }
  .btn-nav:disabled, .btn-nav.disabled {
    opacity: 0.5;
    pointer-events: none;
  }
  #detail-single-map {
    width: 100%;
    height: 350px;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  }
</style>

<div class="row justify-content-center">
  <div class="col-lg-10">
    
    <div class="mb-3">
      <a href="<?= base_url('Lokasi') ?>" class="btn btn-sm btn-light shadow-sm" style="font-weight:600; color:#4b5563;">
        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Data Toko Buah
      </a>
    </div>

    <div class="detail-card">
      <div class="detail-header">
        <h2 class="detail-title"><?= esc($lokasi['nama_lokasi']) ?></h2>
        <p class="detail-address"><i class="fas fa-map-marker-alt mr-2"></i><?= esc($lokasi['alamat_lokasi']) ?></p>
      </div>

      <div class="card-body" style="padding: 30px;">
        <div class="row">
          <!-- Kolom Gambar & Info -->
          <div class="col-md-6 mb-4 mb-md-0">
            <img src="<?= base_url('foto/' . $lokasi['foto_lokasi']) ?>" 
                 onerror="this.onerror=null;this.src='<?= base_url('foto/default.jpg') ?>';" 
                 class="detail-img mb-4" alt="<?= esc($lokasi['nama_lokasi']) ?>">
            
            <div class="info-item">
              <div class="info-icon"><i class="far fa-clock"></i></div>
              <div class="info-text">
                <h6>Jam Operasional</h6>
                <p><?= esc($lokasi['jam_buka']) ?: '-' ?></p>
              </div>
            </div>
            
            <div class="info-item">
              <div class="info-icon"><i class="fas fa-phone-alt"></i></div>
              <div class="info-text">
                <h6>No. Telepon</h6>
                <p><?= esc($lokasi['no_telepon']) ?: '-' ?></p>
              </div>
            </div>

            <div class="info-item">
              <div class="info-icon"><i class="fas fa-map-marked-alt"></i></div>
              <div class="info-text">
                <h6>Wilayah</h6>
                <p>
                  <?php 
                    $wil = ($lokasi['latitude'] > 2.97) ? 'Kisaran' : 'Tanjungbalai';
                    $cls = ($wil == 'Kisaran') ? 'badge-success' : 'badge-warning';
                  ?>
                  <span class="badge <?= $cls ?> p-2" style="font-size:12px;"><?= $wil ?></span>
                </p>
              </div>
            </div>
          </div>

          <!-- Kolom Peta -->
          <div class="col-md-6">
            <div id="detail-single-map"></div>
            <div class="mt-3 text-center">
              <a href="https://www.google.com/maps?q=<?= $lokasi['latitude'] ?>,<?= $lokasi['longitude'] ?>" target="_blank" class="btn btn-outline-primary btn-block" style="border-radius:8px; font-weight:600;">
                <i class="fas fa-directions mr-2"></i>Buka di Google Maps
              </a>
            </div>
            <div class="mt-3 text-muted text-center" style="font-family:monospace; font-size:12px;">
              Lat: <?= $lokasi['latitude'] ?> | Lng: <?= $lokasi['longitude'] ?>
            </div>
          </div>
        </div>
      </div>

      <!-- Navigasi Paginasi Next/Prev Toko -->
      <div class="nav-pagination">
        <?php if ($prevId): ?>
          <a href="<?= base_url('Lokasi/detail/' . $prevId) ?>" class="btn-nav btn-nav-prev">
            <i class="fas fa-chevron-left"></i> Toko Sebelumnya
          </a>
        <?php else: ?>
          <span class="btn-nav btn-nav-prev disabled"><i class="fas fa-chevron-left"></i> Toko Sebelumnya</span>
        <?php endif; ?>

        <?php if ($nextId): ?>
          <a href="<?= base_url('Lokasi/detail/' . $nextId) ?>" class="btn-nav btn-nav-next">
            Toko Selanjutnya <i class="fas fa-chevron-right"></i>
          </a>
        <?php else: ?>
          <span class="btn-nav btn-nav-next disabled">Toko Selanjutnya <i class="fas fa-chevron-right"></i></span>
        <?php endif; ?>
      </div>

    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var lat = <?= $lokasi['latitude'] ?>;
    var lng = <?= $lokasi['longitude'] ?>;
    var nama = "<?= esc($lokasi['nama_lokasi']) ?>";

    var map = L.map('detail-single-map').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var marker = L.marker([lat, lng]).addTo(map);
    marker.bindPopup("<strong>" + nama + "</strong>").openPopup();
});
</script>
