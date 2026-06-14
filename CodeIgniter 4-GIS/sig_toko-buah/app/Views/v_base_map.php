<div class="card">
    <div class="card-body p-0">
        <div id="map" style="width:100%; height:100vh;"></div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // 7 Jenis Basemap
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' });
        var openTopoMap = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenTopoMap' });
        var esriStreet = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        var esriImagery = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        var cartoLight = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        var cartoDark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        var googleStreets = L.tileLayer('http://{s}.google.com/vt?lyrs=m&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains:['mt0','mt1','mt2','mt3'] });

        // Inisialisasi map dengan default layer OSM
        var map = L.map('map', {
            center: [2.9836267951872615, 99.62783500071109],
            zoom: 16,
            layers: [osm]
        });

        // Konfigurasi Layer Control
        var baseMaps = {
            "OpenStreetMap": osm,
            "OpenTopoMap": openTopoMap,
            "Esri Street": esriStreet,
            "Esri Imagery (Satellite)": esriImagery,
            "Carto Light": cartoLight,
            "Carto Dark": cartoDark,
            "Google Streets": googleStreets
        };

        L.control.layers(baseMaps).addTo(map);
    });
</script>