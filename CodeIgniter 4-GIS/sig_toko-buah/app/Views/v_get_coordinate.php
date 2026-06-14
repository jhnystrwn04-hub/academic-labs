<div class="row mb-3">
    <div class="col-md-6">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-primary text-white">Latitude</span>
            </div>
            <input type="text" id="latitude" class="form-control" readonly placeholder="Titik Latitude">
        </div>
    </div>
    <div class="col-md-6">
        <div class="input-group">
            <div class="input-group-prepend">
                <span class="input-group-text bg-primary text-white">Longitude</span>
            </div>
            <input type="text" id="longitude" class="form-control" readonly placeholder="Titik Longitude">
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

        var map = L.map('map', { center: [2.9836267951872615, 99.62783500071109], zoom: 16, layers: [osm] });
        L.control.layers({ "OSM": osm, "Google Streets": googleStreets, "Esri Street": esriStreet, "Esri Imagery": esriImagery, "Carto Light": cartoLight, "Carto Dark": cartoDark, "OpenTopoMap": openTopoMap }).addTo(map);

        // Set default marker bisa didrag
        var marker = L.marker([2.9836267951872615, 99.62783500071109], {draggable: true}).addTo(map);
        
        // Isi nilai input form pertama kali dengan jQuery
        $('#latitude').val(2.9836267951872615);
        $('#longitude').val(99.62783500071109);

        // Event dragend untuk mengupdate koordinat saat marker selesai digeser
        marker.on('dragend', function(e) {
            var position = marker.getLatLng();
            $('#latitude').val(position.lat);
            $('#longitude').val(position.lng);
        });

        // Event click pada map untuk memindahkan marker ke titik klik
        map.on('click', function(e) {
            marker.setLatLng(e.latlng); // Pindahkan marker
            $('#latitude').val(e.latlng.lat);
            $('#longitude').val(e.latlng.lng);
        });
    });
</script>