<div class="row mb-3">
    <div class="col-md-12">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-success text-white"><i class="fas fa-location-arrow"></i>&nbsp; Posisi Anda</span>
            </div>
            <input type="text" id="posisi" class="form-control fw-bold" readonly placeholder="Mencari lokasi perangkat Anda...">
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div id="map" style="width:100%; height:75vh;"></div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OSM' });
        var googleStreets = L.tileLayer('http://{s}.google.com/vt?lyrs=m&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'] });
        var cartoLight = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        var cartoDark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        var esriStreet = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        var esriImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        var openTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenTopoMap' });

        var map = L.map('map', { center: [2.9836267951872615, 99.62783500071109], zoom: 16, layers: [googleStreets] });
        L.control.layers({ "Google Streets": googleStreets, "OSM": osm, "Esri Street": esriStreet, "Esri Imagery": esriImagery, "Carto Light": cartoLight, "Carto Dark": cartoDark, "OpenTopoMap": openTopoMap }).addTo(map);

        // Cek dukungan geolocation pada browser
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                var lat = position.coords.latitude;
                var lng = position.coords.longitude;
                
                // Update text input melalui jQuery
                $('#posisi').val(lat + ", " + lng);

                // Taruh marker di lokasi user & pindahkan kamera map (flyTo / setView)
                var userMarker = L.marker([lat, lng]).addTo(map).bindPopup("<b>Lokasi Anda Saat Ini</b>").openPopup();
                map.setView([lat, lng], 17);
                
            }, function(error) {
                // Handle jika ditolak atau gagal
                $('#posisi').val("Gagal mendapatkan lokasi: " + error.message);
            });
        } else {
            $('#posisi').val("Fitur Geolocation tidak didukung oleh browser Anda.");
        }
    });
</script>