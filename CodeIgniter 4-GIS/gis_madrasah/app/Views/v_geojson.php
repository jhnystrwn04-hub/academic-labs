<div class="card">
    <div class="card-body p-0">
        <div id="map" style="width:100%; height:100vh;"></div>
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

        var map = L.map('map', { center: [2.9836267951872615, 99.62783500071109], zoom: 15, layers: [osm] });
        L.control.layers({ "OSM": osm, "Google Streets": googleStreets, "Esri Street": esriStreet, "Esri Imagery": esriImagery, "Carto Light": cartoLight, "Carto Dark": cartoDark, "OpenTopoMap": openTopoMap }).addTo(map);

        // Load GeoJSON dari URL Placeholder (menggunakan jQuery $.getJSON)
        // Note: URL ini hanyalah contoh URL publik, Anda bisa menggantinya dengan URL aset lokal nantinya
        $.getJSON('https://earthquake.usgs.gov/earthquakes/feed/v1.0/summary/all_hour.geojson', function(data) {
            L.geoJSON(data, {
                onEachFeature: function (feature, layer) {
                    if (feature.properties && feature.properties.title) {
                        layer.bindPopup(feature.properties.title);
                    }
                }
            }).addTo(map);
        });
    });
</script>