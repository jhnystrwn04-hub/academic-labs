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

        var map = L.map('map', { center: [2.9836267951872615, 99.62783500071109], zoom: 16, layers: [osm] });
        L.control.layers({ "OSM": osm, "Google Streets": googleStreets, "Esri Street": esriStreet, "Esri Imagery": esriImagery, "Carto Light": cartoLight, "Carto Dark": cartoDark, "OpenTopoMap": openTopoMap }).addTo(map);

        // Circle 1 (Merah, Radius 150m)
        L.circle([2.9836267951872615, 99.62783500071109], {
            color: 'red',
            fillColor: '#f03',
            fillOpacity: 0.5,
            radius: 150
        }).addTo(map).bindPopup("Zona Radius 150m (Merah)");

        // Circle 2 (Biru, Radius 300m)
        L.circle([2.98810000, 99.62250000], {
            color: 'blue',
            fillColor: '#30f',
            fillOpacity: 0.5,
            radius: 300
        }).addTo(map).bindPopup("Zona Radius 300m (Biru)");
    });
</script>