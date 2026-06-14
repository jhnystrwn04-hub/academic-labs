<div class="row">
    <div class="col-md-7 stretch-card grid-margin">
        <div class="card">
            <div class="card-body p-2">
                <div id="map" style="height: 88vh; width: 100%; border-radius: 8px; z-index: 1;"></div>
            </div>
        </div>
    </div>

    <div class="col-md-5 stretch-card grid-margin">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Form Edit Lokasi</h4>
                <p class="card-description text-warning mb-4">
                    <i class="mdi mdi-lightbulb-on-outline"></i> Klik peta atau geser marker untuk mengubah koordinat
                </p>

                <?php $errors = session()->getFlashdata('errors'); ?>
                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                <?php endif ?>

                <?= form_open_multipart('Lokasi/update/'.$lokasi['id_lokasi']) ?>
                    <div class="form-group">
                        <label>Nama Toko Buah</label>
                        <input type="text" name="nama_lokasi" class="form-control" value="<?= old('nama_lokasi', $lokasi['nama_lokasi']) ?>" placeholder="Masukkan Nama Toko" required>
                    </div>

                    <div class="form-group">
                        <label>Alamat Lengkap</label>
                        <textarea name="alamat_lokasi" class="form-control" rows="3" placeholder="Masukkan Alamat" required><?= old('alamat_lokasi', $lokasi['alamat_lokasi']) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Jam Buka</label>
                        <input type="text" name="jam_buka" class="form-control" value="<?= old('jam_buka', $lokasi['jam_buka']) ?>" placeholder="Contoh: Buka pukul 08.00 - 21.00" required>
                    </div>

                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_telepon" class="form-control" value="<?= old('no_telepon', $lokasi['no_telepon']) ?>" placeholder="Contoh: 0812-3456-7890" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label>Latitude</label>
                            <input type="text" name="latitude" id="lat" class="form-control" value="<?= old('latitude', $lokasi['latitude']) ?>" readonly required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label>Longitude</label>
                            <input type="text" name="longitude" id="lng" class="form-control" value="<?= old('longitude', $lokasi['longitude']) ?>" readonly required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Foto Lokasi</label><br>
                        <img src="<?= base_url('foto/'.$lokasi['foto_lokasi']) ?>" width="80" class="mb-2 rounded shadow-sm" onerror="this.src='<?= base_url('assets/images/no-image.jpg') ?>'">
                        <input type="file" name="foto_lokasi" class="form-control" accept="image/png, image/jpeg, image/jpg">
                        <small class="d-block text-muted mt-1">Kosongkan jika tidak ingin ganti foto</small>
                    </div>

                    <div class="d-flex justify-content-start mt-4">
                        <a href="<?= base_url('Lokasi') ?>" class="btn btn-light me-2">← Batal</a>
                        <button type="submit" class="btn btn-gradient-warning">💾 Simpan Perubahan</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Koordinat Awal dari Database
        var curPos = [<?= $lokasi['latitude'] ?>, <?= $lokasi['longitude'] ?>];

        // Inisialisasi Peta
        let map = L.map('map').setView(curPos, 14);

        // 7 Pilihan Base Map
        let streets = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' });
        let satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: '&copy; Esri' });
        let topo = L.tileLayer('https://{s}.tile.opentopomap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenTopoMap' });
        let dark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        let light = L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' });
        let hybrid = L.tileLayer('http://mt0.google.com/vt/lyrs=y&hl=en&x={x}&y={y}&z={z}', { attribution: '&copy; Google' });
        let terrain = L.tileLayer('http://mt0.google.com/vt/lyrs=p&hl=en&x={x}&y={y}&z={z}', { attribution: '&copy; Google' });

        // Set default basemap
        streets.addTo(map);

        let baseMaps = {
            "OpenStreetMap": streets,
            "Satellite (Esri)": satellite,
            "Google Hybrid": hybrid,
            "Google Terrain": terrain,
            "Topography": topo,
            "Dark Mode": dark,
            "Light Mode": light
        };

        L.control.layers(baseMaps).addTo(map);

        // Marker yang bisa di-drag
        let marker = L.marker(curPos, {
            draggable: true
        }).addTo(map);

        // Event dragend marker update input via jQuery
        marker.on('dragend', function(e) {
            let position = marker.getLatLng();
            $('#lat').val(position.lat.toFixed(8));
            $('#lng').val(position.lng.toFixed(8));
        });

        // Event map click pindahkan marker & update input via jQuery
        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            $('#lat').val(e.latlng.lat.toFixed(8));
            $('#lng').val(e.latlng.lng.toFixed(8));
        });
    });
</script>