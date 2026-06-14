<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h4 class="mb-0 text-primary">
            <i class="fas fa-map-marked-alt"></i> Peta Toko Kelontong &mdash; Kisaran &amp; Tanjungbalai
        </h4>
    </div>
    <div class="col-md-6 text-right">
        <span class="mr-3 font-weight-bold text-muted">
            <i class="fas fa-list"></i> Total: <?= count($lokasi) ?> lokasi
        </span>
        <select id="filter-wilayah" class="form-control d-inline-block w-auto font-weight-bold">
            <option value="all">📍 Semua Wilayah</option>
            <option value="kisaran">📍 Wilayah Kisaran</option>
            <option value="tanjungbalai">📍 Wilayah Tanjungbalai</option>
        </select>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-0 position-relative">
        
        <!-- Peta -->
        <div id="map" style="width: 100%; height: 82vh; border-radius: 5px;"></div>

        <!-- Tombol Floating (Admin Only) -->
        <?php if (session()->get('role') == 'admin') : ?>
            <a href="<?= base_url('lokasi/inputLokasi') ?>" 
               class="btn btn-primary btn-lg shadow" 
               style="position: absolute; bottom: 20px; right: 20px; z-index: 1000; border-radius: 50px; padding: 10px 25px;">
                <i class="fas fa-plus"></i> Tambah Lokasi
            </a>
        <?php endif; ?>

    </div>
</div>

<script>
    $(document).ready(function() {
        // Inisialisasi Peta (Center di antara Kisaran & Tanjungbalai)
        var map = L.map('map', {
            center: [2.9751, 99.7140],
            zoom: 11
        });

        // 7 Basemap Layers
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(map); // Default map
        var googleStreets = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var googleHybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var googleTerrain = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var cartoDark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { maxZoom: 20, attribution: '&copy; CARTO' });
        var esriWorld = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles &copy; Esri' });

        // Layer Control
        var baseMaps = {
            "OpenStreetMap": osm,
            "Google Streets": googleStreets,
            "Google Hybrid": googleHybrid,
            "Google Satellite": googleSat,
            "Google Terrain": googleTerrain,
            "Carto Dark": cartoDark,
            "Esri World": esriWorld
        };
        L.control.layers(baseMaps).addTo(map);

        // Array penampung semua marker untuk fungsi filter
        var markers = [];

        // Looping data lokasi dari PHP ke JavaScript
        <?php foreach ($lokasi as $row) : ?>
            <?php 
                $lat = $row['latitude'];
                $lng = $row['longitude'];
                // Logika pemisahan wilayah: latitude > 2.97 dianggap Kisaran, sisanya Tanjungbalai
                $wilayah = ($lat > 2.97) ? 'kisaran' : 'tanjungbalai';
            ?>
            
            var lat = <?= $lat ?>;
            var lng = <?= $lng ?>;
            var wilayah = '<?= $wilayah ?>';
            
            // Layout Popup
            var popupContent = `
                <div style="width: 200px; text-align: center;">
                    <img src="<?= base_url('foto/' . $row['foto_lokasi']) ?>" width="200" 
                         onerror="this.onerror=null;this.src='<?= base_url('foto/default.jpg') ?>';" 
                         style="border-radius: 5px; margin-bottom: 10px; object-fit: cover; height: 120px;">
                    
                    <h6 style="margin-bottom: 2px; font-weight: bold; text-align: left;"><?= esc($row['nama_lokasi']) ?></h6>
                    <p style="margin-bottom: 8px; font-size: 11px; text-align: left;" class="text-muted">
                        <i class="fas fa-map-marker-alt text-danger"></i> <?= esc($row['alamat_lokasi']) ?>
                    </p>
                    
                    <div style="text-align: left; font-size: 12px; margin-bottom: 10px;">
                        <i class="far fa-clock text-primary w-15px"></i> <?= esc($row['jam_buka']) ?><br>
                        <i class="fas fa-phone text-success w-15px"></i> <?= esc($row['no_telepon']) ?>
                    </div>
                    
                    <p class="text-muted" style="font-size: 10px; margin-bottom: 5px;">
                        <i class="fas fa-globe"></i> ${lat}, ${lng}
                    </p>
                    
                    <a href="https://www.google.com/maps?q=${lat},${lng}" target="_blank" 
                       class="btn btn-primary btn-sm btn-block text-white" style="border-radius: 4px;">
                        <i class="fas fa-external-link-alt"></i> Buka Google Maps
                    </a>
                </div>
            `;

            var marker = L.marker([lat, lng]);
            marker.bindPopup(popupContent);
            
            // Simpan objek marker dan informasi wilayahnya ke dalam array
            markers.push({
                marker: marker,
                wilayah: wilayah
            });
            
            // Tampilkan marker secara default (karena filter default adalah 'all')
            marker.addTo(map);
            
        <?php endforeach; ?>

        // Event Listener untuk Dropdown Filter
        $('#filter-wilayah').on('change', function() {
            var selectedWilayah = $(this).val();

            // Loop seluruh data di array markers
            markers.forEach(function(item) {
                // 1. Hapus marker dari peta terlebih dahulu
                map.removeLayer(item.marker);

                // 2. Tambahkan kembali ke peta jika kondisinya cocok
                if (selectedWilayah === 'all' || item.wilayah === selectedWilayah) {
                    item.marker.addTo(map);
                }
            });
        });
    });
</script>
