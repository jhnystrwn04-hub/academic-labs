<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Peta Sebaran Toko Sepeda</h4>
    <div class="d-flex align-items-center">
        <label class="me-2 fw-bold">Filter:</label>
        <select id="filter-wilayah" class="form-select form-select-sm" style="width: auto;">
            <option value="semua">Semua Wilayah (<span id="count-semua"><?= count($lokasi) ?></span>)</option>
            <option value="kisaran">Kisaran</option>
            <option value="tanjungbalai">Tanjungbalai</option>
        </select>
    </div>
</div>

<div style="position: relative;">
    <div id="map" style="height: 82vh; width: 100%; border-radius: 8px; z-index: 1;"></div>
    
    <?php if(session('role') == 'admin'): ?>
    <a href="<?= base_url('Lokasi/inputLokasi') ?>" class="btn btn-primary rounded-pill shadow" style="position: absolute; bottom: 25px; right: 15px; z-index: 999; padding: 10px 20px;">
        <i class="mdi mdi-plus"></i> Tambah Lokasi
    </a>
    <?php endif; ?>
</div>

<script>
    $(document).ready(function() {
        var map = L.map('map').setView([2.9751, 99.7140], 11);

        var basemaps = {
            "OSM": L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png'),
            "Satelit": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'),
            "Topo": L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png'),
            "Dark": L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png'),
            "Light": L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png'),
            "Street": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}'),
            "NatGeo": L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/NatGeo_World_Map/MapServer/tile/{z}/{y}/{x}')
        };
        basemaps["OSM"].addTo(map);
        L.control.layers(basemaps).addTo(map);

        var allMarkers = [];
        var urlDefaultImg = "<?= base_url('img/no-image.jpg') ?>";

        <?php foreach($lokasi as $row): ?>
            var lat = <?= $row['latitude'] ?>;
            var lng = <?= $row['longitude'] ?>;
            var wilayah = lat > 2.97 ? 'kisaran' : 'tanjungbalai';
            
            var popupContent = `
                <div style="width: 200px; text-align: center;">
                    <img src="<?= base_url('foto/' . $row['foto_lokasi']) ?>" onerror="this.src='${urlDefaultImg}'" style="width: 100%; height: 120px; object-fit: cover; border-radius: 4px; margin-bottom: 8px;">
                    <h6 style="margin: 0; font-weight: bold;"><?= $row['nama_lokasi'] ?></h6>
                    <p style="margin: 5px 0; font-size: 12px; text-align: left;"><?= $row['alamat_lokasi'] ?></p>
                    <p style="margin: 5px 0; font-size: 12px; text-align: left;"><strong>Deskripsi:</strong> <?= $row['deskripsi'] ?></p>
                    <p style="margin: 5px 0; font-size: 11px; color: gray;">${lat}, ${lng}</p>
                    <a href="https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}" target="_blank" class="btn btn-sm btn-info text-white" style="display: block; margin-top: 8px; text-decoration: none;">Buka Google Maps</a>
                </div>
            `;

            var marker = L.marker([lat, lng]).bindPopup(popupContent);
            marker.wilayah = wilayah;
            allMarkers.push(marker);
            marker.addTo(map);
        <?php endforeach; ?>

        $('#filter-wilayah').on('change', function() {
            var val = $(this).val();
            $.each(allMarkers, function(i, m) {
                map.removeLayer(m);
                if (val === 'semua' || m.wilayah === val) {
                    m.addTo(map);
                }
            });
        });
    });
</script>