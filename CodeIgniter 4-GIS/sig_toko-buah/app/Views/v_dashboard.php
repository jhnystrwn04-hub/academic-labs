<div class="row mb-4">
    <div class="col-12">
        <h4 class="font-weight-bold">Selamat datang, <?= session('nama') ?>!</h4>
        <h6 class="text-muted">Login sebagai <?= ucfirst(session('role')) ?></h6>
    </div>
</div>

<div class="row">
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-primary card-img-holder text-white shadow-sm" style="border-radius: 15px;">
            <div class="card-body p-4">
                <img src="<?= base_url('assets/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Total Toko Buah <i class="mdi mdi-store mdi-24px float-end"></i></h4>
                <h2 class="mb-0"><?= $totalLokasi ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-info card-img-holder text-white shadow-sm" style="border-radius: 15px;">
            <div class="card-body p-4">
                <img src="<?= base_url('assets/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Di Kisaran <i class="mdi mdi-map-marker-radius mdi-24px float-end"></i></h4>
                <h2 class="mb-0"><?= $totalKisaran ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-success card-img-holder text-white shadow-sm" style="border-radius: 15px;">
            <div class="card-body p-4">
                <img src="<?= base_url('assets/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Di Tanjungbalai <i class="mdi mdi-map-marker-radius mdi-24px float-end"></i></h4>
                <h2 class="mb-0"><?= $totalTanjungbalai ?></h2>
            </div>
        </div>
    </div>
    <div class="col-md-3 stretch-card grid-margin">
        <div class="card bg-gradient-warning card-img-holder text-white shadow-sm" style="border-radius: 15px;">
            <div class="card-body p-4">
                <img src="<?= base_url('assets/images/dashboard/circle.svg') ?>" class="card-img-absolute" alt="circle-image" />
                <h4 class="font-weight-normal mb-3">Tanggal <i class="mdi mdi-calendar-clock mdi-24px float-end"></i></h4>
                <h3 class="mb-0 mt-2"><?= date('d M Y') ?></h3>
            </div>
        </div>
    </div>
</div>

<!-- 4 Action Buttons Dipindah ke Atas Sini -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-body p-3 d-flex flex-wrap justify-content-center align-items-center gap-2">
                <a href="<?= base_url('Lokasi/pemetaan') ?>" class="btn btn-gradient-info btn-icon-text">
                    <i class="mdi mdi-map btn-icon-prepend"></i> Lihat Peta
                </a>
                <a href="<?= base_url('Lokasi') ?>" class="btn btn-gradient-success btn-icon-text">
                    <i class="mdi mdi-table btn-icon-prepend"></i> Lihat Data Tabel
                </a>
                
                <?php if(session('role') == 'admin'): ?>
                    <a href="<?= base_url('Lokasi/input') ?>" class="btn btn-gradient-primary btn-icon-text">
                        <i class="mdi mdi-plus-circle btn-icon-prepend"></i> Tambah Data
                    </a>
                    <a href="<?= base_url('Lokasi/laporan') ?>" class="btn btn-gradient-danger btn-icon-text">
                        <i class="mdi mdi-printer btn-icon-prepend"></i> Cetak Laporan
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Card 1: Informasi Toko Buah (Carousel) -->
    <div class="col-md-5 grid-margin stretch-card">
        <div class="card shadow-sm border-0" style="border-radius: 15px; overflow: hidden;">
            <div class="card-body p-0">
                <div class="bg-gradient-dark text-white p-3 text-center">
                    <h5 class="mb-0"><i class="mdi mdi-view-carousel"></i> Detail Lokasi</h5>
                    <small class="text-white-50">Gunakan panah untuk navigasi detail</small>
                </div>
                
                <!-- Hilangkan data-bs-ride="carousel" agar tidak auto-slide -->
                <div id="carouselLokasi" class="carousel slide" data-bs-interval="false">
                    <div class="carousel-inner">
                        <?php if (empty($lokasi)): ?>
                            <div class="carousel-item active p-4 text-center">
                                <p class="text-muted">Belum ada data toko buah.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($lokasi as $index => $l): ?>
                                <div class="carousel-item <?= $index == 0 ? 'active' : '' ?>" 
                                     data-lat="<?= $l['latitude'] ?>" 
                                     data-lng="<?= $l['longitude'] ?>"
                                     data-nama="<?= $l['nama_lokasi'] ?>">
                                    
                                    <div class="p-3 text-center">
                                        <?php if (!empty($l['foto_lokasi']) && file_exists('foto/' . $l['foto_lokasi'])): ?>
                                            <img src="<?= base_url('foto/' . $l['foto_lokasi']) ?>" alt="<?= $l['nama_lokasi'] ?>" class="img-fluid rounded mb-3" style="height: 200px; object-fit: cover; width: 100%;">
                                        <?php else: ?>
                                            <div class="bg-light d-flex justify-content-center align-items-center rounded mb-3" style="height: 200px; width: 100%;">
                                                <i class="mdi mdi-image-off text-muted" style="font-size: 50px;"></i>
                                            </div>
                                        <?php endif; ?>
                                        
                                        <h4 class="text-primary font-weight-bold"><?= $l['nama_lokasi'] ?></h4>
                                        <p class="text-muted mb-1"><i class="mdi mdi-map-marker"></i> <?= $l['alamat_lokasi'] ?></p>
                                        <?php if (isset($l['no_telepon']) && !empty($l['no_telepon'])): ?>
                                            <p class="text-muted mb-0"><i class="mdi mdi-phone"></i> <?= $l['no_telepon'] ?></p>
                                        <?php endif; ?>
                                        <?php if (isset($l['jam_buka']) && !empty($l['jam_buka'])): ?>
                                            <p class="text-muted"><i class="mdi mdi-clock-outline"></i> <?= $l['jam_buka'] ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <?php if (!empty($lokasi) && count($lokasi) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselLokasi" data-bs-slide="prev" style="background: rgba(0,0,0,0.1); width: 40px;">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselLokasi" data-bs-slide="next" style="background: rgba(0,0,0,0.1); width: 40px;">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Peta Lokasi (Leaflet) -->
    <div class="col-md-7 grid-margin stretch-card">
        <div class="card shadow-sm border-0">
            <div class="card-body p-1">
                <div id="map-dashboard" style="height: 400px; width: 100%; border-radius: 8px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Map Script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php if (!empty($lokasi)): ?>
        // Inisialisasi Peta berdasarkan item pertama
        const initialLat = <?= $lokasi[0]['latitude'] ?>;
        const initialLng = <?= $lokasi[0]['longitude'] ?>;

        const map = L.map('map-dashboard').setView([initialLat, initialLng], 12);
        
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const allMarkers = [];

        <?php foreach ($lokasi as $idx => $row): ?>
            var marker_<?= $idx ?> = L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>]).addTo(map);
            marker_<?= $idx ?>.bindPopup('<b><?= esc($row['nama_lokasi']) ?></b>');
            allMarkers.push(marker_<?= $idx ?>);
        <?php endforeach; ?>

        // Buka popup untuk marker pertama
        if(allMarkers.length > 0) {
            allMarkers[0].openPopup();
            // Sesuaikan zoom
            var group = new L.featureGroup(allMarkers);
            map.fitBounds(group.getBounds(), { padding: [20, 20] });
        }

        // Listener saat Carousel berpindah
        const carouselEl = document.getElementById('carouselLokasi');
        carouselEl.addEventListener('slid.bs.carousel', function (event) {
            const activeItem = event.relatedTarget;
            const lat = parseFloat(activeItem.getAttribute('data-lat'));
            const lng = parseFloat(activeItem.getAttribute('data-lng'));
            const idx = event.to; // index slide yang aktif

            if(lat && lng && allMarkers[idx]) {
                map.flyTo([lat, lng], 16, { animate: true, duration: 1 });
                allMarkers[idx].openPopup();
            }
        });
    <?php else: ?>
        const map = L.map('map-dashboard').setView([-0.789275, 113.921327], 5);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);
    <?php endif; ?>
});
</script>