<div class="row">
    <div class="col-md-7">
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-map-marker-alt"></i> Peta Lokasi</h4>
            </div>
            <div class="card-body p-0">
                <div id="map" style="width: 100%; height: 88vh;"></div>
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card card-primary">
            <div class="card-header">
                <h4><i class="fas fa-edit"></i> <?= $judul ?></h4>
            </div>
            <div class="card-body">

                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <?= session()->getFlashdata('error') ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                <?php endif; ?>

                <?php helper('form'); ?>
                <?= form_open_multipart('Lokasi/update/' . $lokasi['id_lokasi']) ?>
                <?= csrf_field() ?>

                <div class="alert alert-info py-2">
                    💡 Klik peta atau geser marker untuk mengubah koordinat
                </div>

                <div class="form-group mb-3">
                    <label for="nama_lokasi">Nama Toko Kelontong</label>
                    <input type="text" name="nama_lokasi" id="nama_lokasi" class="form-control <?= ($validation->hasError('nama_lokasi')) ? 'is-invalid' : '' ?>" value="<?= old('nama_lokasi', $lokasi['nama_lokasi']) ?>">
                    <div class="invalid-feedback"><?= $validation->getError('nama_lokasi') ?></div>
                </div>

                <div class="form-group mb-3">
                    <label for="alamat_lokasi">Alamat</label>
                    <textarea name="alamat_lokasi" id="alamat_lokasi" class="form-control <?= ($validation->hasError('alamat_lokasi')) ? 'is-invalid' : '' ?>" rows="3"><?= old('alamat_lokasi', $lokasi['alamat_lokasi']) ?></textarea>
                    <div class="invalid-feedback"><?= $validation->getError('alamat_lokasi') ?></div>
                </div>

                <div class="form-group mb-3">
                    <label for="jam_buka">Jam Buka</label>
                    <input type="text" name="jam_buka" id="jam_buka" class="form-control <?= ($validation->hasError('jam_buka')) ? 'is-invalid' : '' ?>" value="<?= old('jam_buka', $lokasi['jam_buka']) ?>" placeholder="Misal: 08:00 - 22:00 WIB">
                    <div class="invalid-feedback"><?= $validation->getError('jam_buka') ?></div>
                </div>

                <div class="form-group mb-3">
                    <label for="no_telepon">No Telepon</label>
                    <input type="text" name="no_telepon" id="no_telepon" class="form-control <?= ($validation->hasError('no_telepon')) ? 'is-invalid' : '' ?>" value="<?= old('no_telepon', $lokasi['no_telepon']) ?>" placeholder="Misal: 08123456789">
                    <div class="invalid-feedback"><?= $validation->getError('no_telepon') ?></div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="lat">Latitude</label>
                            <input type="text" name="latitude" id="lat" class="form-control <?= ($validation->hasError('latitude')) ? 'is-invalid' : '' ?>" value="<?= old('latitude', $lokasi['latitude']) ?>" readonly>
                            <div class="invalid-feedback"><?= $validation->getError('latitude') ?></div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label for="lng">Longitude</label>
                            <input type="text" name="longitude" id="lng" class="form-control <?= ($validation->hasError('longitude')) ? 'is-invalid' : '' ?>" value="<?= old('longitude', $lokasi['longitude']) ?>" readonly>
                            <div class="invalid-feedback"><?= $validation->getError('longitude') ?></div>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <label for="foto_lokasi">Foto Lokasi</label><br>
                    <img src="<?= base_url('foto/'.$lokasi['foto_lokasi']) ?>" width="80" class="mb-2 border rounded" onerror="this.onerror=null;this.src='<?= base_url('foto/default.jpg') ?>';">
                    <input type="file" name="foto_lokasi" id="foto_lokasi" class="form-control-file <?= ($validation->hasError('foto_lokasi')) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png">
                    <small class="d-block text-muted">Kosongkan jika tidak ingin ganti foto</small>
                    <div class="invalid-feedback d-block"><?= $validation->getError('foto_lokasi') ?></div>
                </div>

                <div class="text-left mt-4">
                    <a href="<?= base_url('Lokasi') ?>" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Koordinat posisi awal dari data lokasi (bisa di-override old() jika gagal validasi)
        var curPos = [<?= old('latitude', $lokasi['latitude']) ?>, <?= old('longitude', $lokasi['longitude']) ?>];
        
        // 7 Basemap Layers
        var osm = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' });
        var googleStreets = L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var googleHybrid = L.tileLayer('http://{s}.google.com/vt/lyrs=s,h&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var googleSat = L.tileLayer('http://{s}.google.com/vt/lyrs=s&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var googleTerrain = L.tileLayer('http://{s}.google.com/vt/lyrs=p&x={x}&y={y}&z={z}', { maxZoom: 20, subdomains: ['mt0', 'mt1', 'mt2', 'mt3'], attribution: '&copy; Google' });
        var cartoDark = L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { maxZoom: 20, attribution: '&copy; CARTO' });
        var esriWorld = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { maxZoom: 19, attribution: 'Tiles &copy; Esri' });

        // Inisialisasi Peta
        var map = L.map('map', {
            center: curPos,
            zoom: 16,
            layers: [googleStreets] // Default layer
        });

        // Layer Control
        var baseMaps = {
            "OpenStreetMap": osm,
            "Google Streets": googleStreets,
            "Google Hybrid": googleHybrid,
            "Google Satellite": googleSat,
            "Google Terrain": googleTerrain,
            "Carto Dark": cartoDark,
            "Esri World": esriWorld
        };
        L.control.layers(baseMaps).addTo(map);

        // Marker draggable pada posisi data
        var marker = L.marker(curPos, { draggable: true }).addTo(map);

        // Event dragend -> update #lat dan #lng
        marker.on('dragend', function(e) {
            var position = marker.getLatLng();
            $('#lat').val(position.lat);
            $('#lng').val(position.lng);
            map.panTo(position); // opsional: pan peta ke posisi marker baru
        });

        // Event map.on('click') -> pindah marker + update #lat dan #lng
        map.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;
            marker.setLatLng([lat, lng]);
            $('#lat').val(lat);
            $('#lng').val(lng);
        });
    });
</script>