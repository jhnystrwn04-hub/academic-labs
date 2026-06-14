<div class="card">
    <div class="card-header bg-primary text-white">
        <h3 class="card-title">Peta Basic (OpenStreetMap)</h3>
    </div>
    <div class="card-body p-0">
        <div id="map" style="width:100%; height:100vh;"></div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Inisialisasi peta dan titik tengah
        var map = L.map('map').setView([2.9836267951872615, 99.62783500071109], 16);
        
        // Load basemap OSM
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);
    });
</script>