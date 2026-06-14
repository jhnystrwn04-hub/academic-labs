<div class="row">
    <div class="col-12 mb-3">
        <a href="<?= base_url('Lokasi') ?>" class="btn btn-secondary">
            <i class="mdi mdi-arrow-left"></i> Kembali ke Data Toko
        </a>
    </div>

    <div class="col-12 col-md-4 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body text-center">
                <img src="<?= base_url('foto/' . $lokasi['foto_lokasi']) ?>" 
                     onerror="this.onerror=null;this.src='<?= base_url('img/no-image.jpg') ?>';" 
                     alt="Foto Toko" class="img-fluid rounded mb-3" style="max-height: 250px; object-fit: cover; width: 100%;">
                
                <h4 class="card-title fw-bold text-dark"><?= esc($lokasi['nama_lokasi']) ?></h4>
                <p class="text-muted small"><i class="mdi mdi-map-marker text-danger"></i> <?= esc($lokasi['alamat_lokasi']) ?></p>
                
                <hr>
                
                <div class="text-start mt-3">
                    <h6 class="fw-bold">Deskripsi Toko</h6>
                    <p class="text-secondary" style="font-size: 14px;"><?= esc($lokasi['deskripsi']) ?></p>
                </div>
                
                <hr>

                <div class="row text-center mt-3">
                    <div class="col-6 border-end">
                        <small class="text-muted d-block">Latitude</small>
                        <span class="fw-bold font-monospace"><?= esc($lokasi['latitude']) ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Longitude</small>
                        <span class="fw-bold font-monospace"><?= esc($lokasi['longitude']) ?></span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="https://www.google.com/maps?q=<?= $lokasi['latitude'] ?>,<?= $lokasi['longitude'] ?>" target="_blank" class="btn btn-primary w-100">
                        <i class="mdi mdi-google-maps"></i> Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-8 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="mdi mdi-map"></i> Peta Lokasi</h5>
                <span class="badge bg-primary">
                    <?php echo ($lokasi['latitude'] > 2.97) ? 'Kisaran' : 'Tanjungbalai'; ?>
                </span>
            </div>
            <div class="card-body p-0">
                <div id="detail-map" style="width: 100%; height: 500px;"></div>
            </div>
        </div>
    </div>
    
    <!-- Paginasi Detail -->
    <div class="col-12 mb-5">
        <div class="d-flex justify-content-between bg-white p-3 rounded shadow-sm">
            <?php if ($prevId): ?>
                <a href="<?= base_url('Lokasi/detail/' . $prevId) ?>" class="btn btn-outline-dark fw-bold">
                    <i class="mdi mdi-chevron-left"></i> Toko Sebelumnya
                </a>
            <?php else: ?>
                <span class="btn btn-outline-secondary disabled fw-bold">
                    <i class="mdi mdi-chevron-left"></i> Toko Sebelumnya
                </span>
            <?php endif; ?>

            <?php if ($nextId): ?>
                <a href="<?= base_url('Lokasi/detail/' . $nextId) ?>" class="btn btn-dark fw-bold">
                    Toko Selanjutnya <i class="mdi mdi-chevron-right"></i>
                </a>
            <?php else: ?>
                <span class="btn btn-secondary disabled fw-bold">
                    Toko Selanjutnya <i class="mdi mdi-chevron-right"></i>
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var lat = <?= $lokasi['latitude'] ?>;
    var lng = <?= $lokasi['longitude'] ?>;
    var nama = "<?= esc($lokasi['nama_lokasi']) ?>";

    var map = L.map('detail-map').setView([lat, lng], 16);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(map);

    var marker = L.marker([lat, lng]).addTo(map);
    marker.bindPopup("<div class='text-center p-2'><strong>" + nama + "</strong></div>").openPopup();
});
</script>
