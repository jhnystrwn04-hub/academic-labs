<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="m-0 font-weight-bold">Peta Toko Buah — Kisaran & Tanjungbalai</h4>
    <div class="d-flex align-items-center">
        <span class="me-3 font-weight-bold text-muted">Total: <?= count($lokasi) ?> lokasi</span>
        <select id="filter-wilayah" class="form-select form-select-sm border-primary" style="width: 180px;">
            <option value="all">Semua Wilayah</option>
            <option value="kisaran">Kisaran</option>
            <option value="tanjungbalai">Tanjungbalai</option>
        </select>
    </div>
</div>

<div style="position: relative; height: 82vh; border-radius: 8px; overflow: hidden; z-index: 1;" class="shadow-sm border">
    <div id="map" style="height: 100%; width: 100%;"></div>

    <?php if(session('role') == 'admin'): ?>
        <a href="<?= base_url('Lokasi/input') ?>" class="btn btn-gradient-primary rounded-pill shadow" style="position: absolute; bottom: 20px; right: 20px; z-index: 1000;">
            <i class="mdi mdi-plus"></i> Tambah Lokasi
        </a>
    <?php endif; ?>
</div>

<script>
    $(document).ready(function() {
        // Center Peta di antara Kisaran & Tanjungbalai
        let map = L.map('map').setView([2.9751, 99.7140], 11);

        // 7 Pilihan Base Map
        let streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' });
        let satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        let topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenTopoMap' });
        let dark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        let light = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        let hybrid = L.tileLayer('http://mt0.google.com/vt/lyrs=y&hl=en&x={x}&y={y}&z={z}', { attribution: '&copy; Google' });
        let terrain = L.tileLayer('http://mt0.google.com/vt/lyrs=p&hl=en&x={x}&y={y}&z={z}', { attribution: '&copy; Google' });

        streets.addTo(map);

        let baseMaps = {
            "OpenStreetMap": streets,
            "Satellite (Esri)": satellite,
            "Google Hybrid": hybrid,
            "Google Terrain": terrain,
            "Topography": topo,
            "Dark Mode": dark,
            "Light Mode": light
        };

        L.control.layers(baseMaps).addTo(map);

        // Array penampung marker
        let allMarkers = [];

        <?php foreach($lokasi as $l): ?>
            // Logika sederhana: Lat di atas 2.97 = Kisaran, sisanya Tanjungbalai
            <?php $wilayah = ($l['latitude'] > 2.97) ? 'kisaran' : 'tanjungbalai'; ?>
            
            var marker_<?= $l['id_lokasi'] ?> = L.marker([<?= $l['latitude'] ?>, <?= $l['longitude'] ?>]);
            
            var popupHTML = `
                <div style="text-align:center; min-width: 200px;">
                    <img src="<?= base_url('foto/'.$l['foto_lokasi']) ?>" width="200" height="120" style="border-radius: 5px; object-fit: cover; margin-bottom: 8px;" onerror="this.src='<?= base_url('assets/images/no-image.jpg') ?>'">
                    <h6 style="margin: 0; font-weight: bold;"><?= esc($l['nama_lokasi']) ?></h6>
                    <small style="display: block; margin-top: 4px; line-height: 1.2;"><?= esc($l['alamat_lokasi']) ?></small>
                    <hr style="margin: 8px 0;">
                    <div style="text-align: left;">
                        <small style="display: block; margin-bottom: 2px;"><i class="mdi mdi-clock text-warning"></i> <?= esc($l['jam_buka']) ?></small>
                        <small style="display: block; margin-bottom: 2px;"><i class="mdi mdi-phone text-success"></i> <?= esc($l['no_telepon']) ?></small>
                    </div>
                    <small class="text-muted" style="display: block; margin-top: 8px;">📍 <?= $l['latitude'] ?>, <?= $l['longitude'] ?></small>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=<?= $l['latitude'] ?>,<?= $l['longitude'] ?>" target="_blank" class="btn btn-sm btn-gradient-primary mt-2" style="width: 100%;">Buka Google Maps</a>
                </div>
            `;
            
            marker_<?= $l['id_lokasi'] ?>.bindPopup(popupHTML);
            marker_<?= $l['id_lokasi'] ?>.wilayah = '<?= $wilayah ?>'; // Set custom property untuk filter
            
            allMarkers.push(marker_<?= $l['id_lokasi'] ?>);
            marker_<?= $l['id_lokasi'] ?>.addTo(map);
        <?php endforeach; ?>

        // Event listener untuk Filter Dropdown (jQuery)
        $('#filter-wilayah').on('change', function() {
            var selectedWilayah = $(this).val();
            
            // Hapus semua marker dari peta
            $.each(allMarkers, function(index, marker) {
                map.removeLayer(marker);
            });

            // Tampilkan kembali sesuai wilayah
            $.each(allMarkers, function(index, marker) {
                if (selectedWilayah === 'all' || marker.wilayah === selectedWilayah) {
                    marker.addTo(map);
                }
            });
        });
    });
</script>