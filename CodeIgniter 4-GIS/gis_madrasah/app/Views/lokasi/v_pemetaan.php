<style>
    /* Full screen map overrides */
    #map-container {
        position: relative;
        width: 100%;
        height: calc(100vh - 72px); /* subtract header height roughly */
        margin: -1.5rem; /* negate padding from main */
        width: calc(100% + 3rem);
    }
    
    #map {
        width: 100%;
        height: 100%;
        z-index: 1;
    }
    
    .floating-panel {
        position: absolute;
        top: 20px;
        left: 60px;
        z-index: 1000;
        width: 350px;
        max-width: 90vw;
    }
    
    /* Responsive adjustment for sidebar collapse */
    @media (max-width: 1024px) {
        .floating-panel {
            left: 20px;
            width: calc(100vw - 40px);
        }
    }
</style>

<div id="map-container">
    <!-- Floating Filter Box -->
    <div class="floating-panel glass p-5 rounded-2xl border border-white/40 dark:border-gray-700/50 shadow-xl">
        <div class="flex items-center gap-3 mb-4">
            <div class="p-2 bg-blue-600 rounded-lg text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"></path></svg>
            </div>
            <h5 class="text-lg font-bold text-gray-900 dark:text-white">Peta Sebaran</h5>
        </div>
        
        <form action="<?= base_url('Lokasi/pemetaan') ?>" method="get" class="mb-4">
            <label class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-2">Filter Wilayah</label>
            <select name="wilayah" class="w-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500/50 shadow-sm transition-all" onchange="this.form.submit()">
                <option value="">Semua Wilayah</option>
                <option value="kisaran" <?= (isset($wilayah) && $wilayah == 'kisaran') ? 'selected' : '' ?>>Kisaran</option>
                <option value="tanjungbalai" <?= (isset($wilayah) && $wilayah == 'tanjungbalai') ? 'selected' : '' ?>>Tanjungbalai</option>
            </select>
        </form>
        
        <div class="flex items-center justify-between p-3.5 bg-white/80 dark:bg-gray-800/80 rounded-xl border border-gray-100 dark:border-gray-700 shadow-sm">
            <span class="text-sm font-semibold text-gray-600 dark:text-gray-400">Total Ditemukan</span>
            <span class="px-3 py-1 bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-400 text-sm font-bold rounded-lg"><?= count($lokasi) ?> Data</span>
        </div>
    </div>

    <!-- Loading Indicator -->
    <div id="loading" class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white dark:bg-gray-800 px-6 py-4 rounded-full shadow-2xl text-blue-600 dark:text-blue-400 font-bold flex items-center gap-3 z-[2000]">
        <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
        Memuat Peta...
    </div>

    <!-- Map Canvas -->
    <div id="map"></div>
</div>

<script>
    $(document).ready(function() {
        // 1. Definisi 7 Jenis Basemap
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' });
        var googleStreets = L.tileLayer('http://{s}.google.com/vt?lyrs=m&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'] });
        var cartoLight = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        var cartoDark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        var esriStreet = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        var esriImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        var openTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenTopoMap' });

        // Cek dark mode theme
        const isDark = document.documentElement.classList.contains('dark');
        var defaultLayer = isDark ? cartoDark : googleStreets;

        // 2. Inisialisasi Peta
        var map = L.map('map', {
            center: [2.9751, 99.7140],
            zoom: 12,
            zoomControl: false,
            layers: [defaultLayer]
        });

        // Pindahkan zoom control ke kanan bawah agar tidak tertutup floating panel
        L.control.zoom({ position: 'bottomright' }).addTo(map);

        // 3. Konfigurasi Layer Control
        var baseMaps = {
            "Google Streets": googleStreets,
            "OpenStreetMap": osm,
            "OpenTopoMap": openTopoMap,
            "Esri Street": esriStreet,
            "Esri Imagery": esriImagery,
            "Carto Light": cartoLight,
            "Carto Dark": cartoDark
        };

        L.control.layers(baseMaps, null, { position: 'bottomleft' }).addTo(map);

        // 4. Render Marker dengan MarkerCluster
        var markers = L.markerClusterGroup({
            spiderfyOnMaxZoom: true,
            showCoverageOnHover: false,
            zoomToBoundsOnClick: true
        });

        <?php foreach ($lokasi as $row): ?>
        var marker_<?= $row['id_lokasi'] ?> = L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>])
          .bindPopup(`
            <div class="text-center w-[220px] font-sans">
              <img src="<?= base_url('foto/'.$row['foto_lokasi']) ?>" 
                   style="width: 100%; height: 140px; object-fit: cover; border-radius: 8px;" 
                   class="mb-3 shadow-sm"
                   onerror="this.src='<?= base_url('foto/default.jpg') ?>'">
              <h6 class="mb-1 font-bold text-gray-900 text-base leading-tight"><?= esc($row['nama_lokasi']) ?></h6>
              <p class="text-gray-500 text-xs mb-3 leading-snug"><?= esc($row['alamat_lokasi']) ?></p>
              
              <div class="bg-gray-50 p-2 rounded-lg mb-3 text-left border border-gray-100">
                  <span class="block text-gray-400 text-[10px] uppercase font-bold tracking-wider mb-0.5">Koordinat</span>
                  <span class="font-semibold text-gray-700 text-xs font-mono"><?= $row['latitude'] ?>, <?= $row['longitude'] ?></span>
              </div>
              
              <a href="https://maps.google.com/?q=<?= $row['latitude'] ?>,<?= $row['longitude'] ?>" target="_blank" class="block w-full text-center bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg py-2 transition-colors text-sm">
                Lihat di Google Maps
              </a>
            </div>
          `);
        markers.addLayer(marker_<?= $row['id_lokasi'] ?>);
        <?php endforeach; ?>

        map.addLayer(markers);

        map.whenReady(function() { 
            document.getElementById('loading').style.display = 'none'; 
        });
    });
</script>