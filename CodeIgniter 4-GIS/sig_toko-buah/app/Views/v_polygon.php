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

        var map = L.map('map', { center: [2.9836267951872615, 99.62783500071109], zoom: 15, layers: [googleStreets] });
        L.control.layers({ "Google Streets": googleStreets, "OSM": osm, "Esri Street": esriStreet, "Esri Imagery": esriImagery, "Carto Light": cartoLight, "Carto Dark": cartoDark, "OpenTopoMap": openTopoMap }).addTo(map);

        // Titik-titik sudut Polygon
        var polygonPoints = [
            [2.985000, 99.623000],
            [2.982000, 99.626000],
            [2.981000, 99.630000],
            [2.986000, 99.630000]
        ];

        var polygon = L.polygon(polygonPoints, {
            color: 'purple',
            fillColor: 'purple',
            fillOpacity: 0.4
        }).addTo(map);
        
        polygon.bindPopup("<b>Kawasan Tertentu Kisaran</b>");
    });
</script>