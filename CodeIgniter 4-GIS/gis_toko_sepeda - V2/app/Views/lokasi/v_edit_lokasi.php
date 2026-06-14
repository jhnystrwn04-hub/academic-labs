<div class="row">
    <div class="col-md-7">
        <div id="map" style="height: 88vh; width: 100%; border-radius: 8px; border: 2px solid #ddd;"></div>
    </div>
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="alert alert-info py-2">
                    <i class="mdi mdi-lightbulb-on text-warning"></i> <strong>Hint:</strong> Klik peta atau geser marker untuk mengubah koordinat.
                </div>
                
                <?php $errors = session()->getFlashdata('errors'); ?>
                
                <?= form_open_multipart('Lokasi/updateData/' . $lokasi['id_lokasi']) ?>
                    <div class="form-group mb-3">
                        <label>Nama Toko Sepeda *</label>
                        <input type="text" name="nama_lokasi" class="form-control <?= isset($errors['nama_lokasi']) ? 'is-invalid' : '' ?>" value="<?= old('nama_lokasi', $lokasi['nama_lokasi']) ?>" required>
                    </div>
                    <div class="form-group mb-3">
                        <label>Alamat *</label>
                        <textarea name="alamat_lokasi" rows="3" class="form-control <?= isset($errors['alamat_lokasi']) ? 'is-invalid' : '' ?>" required><?= old('alamat_lokasi', $lokasi['alamat_lokasi']) ?></textarea>
                    </div>
                    <div class="form-group mb-3">
                        <label>Deskripsi Toko *</label>
                        <textarea name="deskripsi" rows="2" class="form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>" required><?= old('deskripsi', $lokasi['deskripsi']) ?></textarea>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label>Latitude *</label>
                            <input type="text" name="latitude" id="lat" class="form-control" value="<?= old('latitude', $lokasi['latitude']) ?>" readonly required>
                        </div>
                        <div class="col-md-6">
                            <label>Longitude *</label>
                            <input type="text" name="longitude" id="lng" class="form-control" value="<?= old('longitude', $lokasi['longitude']) ?>" readonly required>
                        </div>
                    </div>
                    <div class="form-group mb-4">
                        <label>Foto Lokasi (Opsional)</label><br>
                        <img src="<?= base_url('foto/' . $lokasi['foto_lokasi']) ?>" alt="Foto Lama" class="img-thumbnail mb-2" style="max-height: 100px;">
                        <input type="file" name="foto_lokasi" class="form-control <?= isset($errors['foto_lokasi']) ? 'is-invalid' : '' ?>" accept=".jpg,.jpeg,.png">
                        <small class="text-muted">Kosongkan jika tidak ingin mengganti foto.</small>
                    </div>
                    
                    <div class="text-start">
                        <a href="<?= base_url('Lokasi') ?>" class="btn btn-secondary me-2"><i class="mdi mdi-arrow-left"></i> Batal</a>
                        <button type="submit" class="btn btn-success"><i class="mdi mdi-content-save"></i> Simpan Perubahan</button>
                    </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var startLat = <?= $lokasi['latitude'] ?>;
        var startLng = <?= $lokasi['longitude'] ?>;

        var map = L.map('map').setView([startLat, startLng], 14);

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

        var marker = L.marker([startLat, startLng], {draggable: true}).addTo(map);

        marker.on('dragend', function(e) {
            var pos = e.target.getLatLng();
            $('#lat').val(pos.lat.toFixed(8));
            $('#lng').val(pos.lng.toFixed(8));
        });

        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            $('#lat').val(e.latlng.lat.toFixed(8));
            $('#lng').val(e.latlng.lng.toFixed(8));
        });
    });
</script>