<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">Perbarui Titik Lokasi</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400">Edit informasi dan titik koordinat dari lokasi Madrasah/MIS yang telah terdaftar.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Map Section -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-full flex flex-col">
            <div class="p-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Geser Marker Peta</h3>
            </div>
            <div class="flex-1 p-0 relative min-h-[400px] lg:min-h-[600px]">
                <div id="map" class="absolute inset-0 w-full h-full z-10"></div>
            </div>
        </div>
    </div>

    <!-- Form Section -->
    <div class="lg:col-span-1">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
            <div class="p-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex items-center gap-2">
                <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Form Edit Lokasi</h3>
            </div>
            <div class="p-5">
                
                <?php if (session()->getFlashdata('error')) : ?>
                    <div class="mb-4 rounded-xl bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 p-4 text-sm font-medium text-red-800 dark:text-red-200">
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('success')) : ?>
                    <div class="mb-4 rounded-xl bg-green-50 dark:bg-green-900/30 border border-green-200 dark:border-green-800 p-4 text-sm font-medium text-green-800 dark:text-green-200">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <?= form_open_multipart('Lokasi/update/' . $lokasi['id_lokasi']) ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lokasi" class="w-full bg-gray-50 dark:bg-gray-900 border <?= validation_show_error('nama_lokasi') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-900 dark:text-white rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-shadow" value="<?= old('nama_lokasi', $lokasi['nama_lokasi']) ?>">
                        <?php if(validation_show_error('nama_lokasi')): ?>
                            <p class="mt-1 text-xs text-red-500"><?= validation_show_error('nama_lokasi') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Alamat Lokasi <span class="text-red-500">*</span></label>
                        <textarea name="alamat_lokasi" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border <?= validation_show_error('alamat_lokasi') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-900 dark:text-white rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-amber-500/50 transition-shadow"><?= old('alamat_lokasi', $lokasi['alamat_lokasi']) ?></textarea>
                        <?php if(validation_show_error('alamat_lokasi')): ?>
                            <p class="mt-1 text-xs text-red-500"><?= validation_show_error('alamat_lokasi') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Latitude <span class="text-red-500">*</span></label>
                            <input type="text" name="latitude" id="Latitude" class="w-full bg-gray-100 dark:bg-gray-800 border <?= validation_show_error('latitude') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-600 dark:text-gray-400 font-mono text-sm rounded-xl px-3 py-2.5 cursor-not-allowed" value="<?= old('latitude', $lokasi['latitude']) ?>" readonly>
                            <?php if(validation_show_error('latitude')): ?>
                                <p class="mt-1 text-xs text-red-500"><?= validation_show_error('latitude') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Longitude <span class="text-red-500">*</span></label>
                            <input type="text" name="longitude" id="Longitude" class="w-full bg-gray-100 dark:bg-gray-800 border <?= validation_show_error('longitude') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-600 dark:text-gray-400 font-mono text-sm rounded-xl px-3 py-2.5 cursor-not-allowed" value="<?= old('longitude', $lokasi['longitude']) ?>" readonly>
                            <?php if(validation_show_error('longitude')): ?>
                                <p class="mt-1 text-xs text-red-500"><?= validation_show_error('longitude') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Foto Lokasi (Opsional)</label>
                        <input type="file" name="foto_lokasi" accept="image/*" class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-amber-50 file:text-amber-700 dark:file:bg-gray-700 dark:file:text-gray-300 hover:file:bg-amber-100 dark:hover:file:bg-gray-600 transition-colors border <?= validation_show_error('foto_lokasi') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> rounded-xl p-1 bg-white dark:bg-gray-900">
                        <?php if(validation_show_error('foto_lokasi')): ?>
                            <p class="mt-1 text-xs text-red-500"><?= validation_show_error('foto_lokasi') ?></p>
                        <?php endif; ?>
                        
                        <?php if($lokasi['foto_lokasi'] != ''): ?>
                            <div class="mt-3 p-2 bg-gray-50 dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 inline-block">
                                <p class="text-[10px] text-gray-400 uppercase tracking-wide mb-1">Foto Saat Ini</p>
                                <img src="<?= base_url('foto/' . $lokasi['foto_lokasi']) ?>" class="h-20 w-auto rounded-lg object-cover shadow-sm">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <button type="submit" class="flex-1 bg-amber-500 hover:bg-amber-600 text-white font-medium rounded-xl py-3 flex items-center justify-center gap-2 transition-colors shadow-sm shadow-amber-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                            Perbarui Data
                        </button>
                        <a href="<?= base_url('Lokasi') ?>" class="px-6 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium rounded-xl transition-colors flex items-center justify-center">
                            Batal
                        </a>
                    </div>

                <?= form_close() ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Cek dark mode theme
        const isDark = document.documentElement.classList.contains('dark');
        var defaultLayer = isDark 
            ? L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO' }) 
            : L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' });

        // Mengambil titik lokasi yang ada di database atau nilai form error sebelumnya
        var currentLat = $('#Latitude').val();
        var currentLng = $('#Longitude').val();

        // Inisialisasi Peta
        var map = L.map('map', {
            center: [currentLat, currentLng],
            zoom: 16,
            layers: [defaultLayer]
        });

        // Marker ditempatkan sesuai data (Draggable)
        var marker = L.marker([currentLat, currentLng], { draggable: true }).addTo(map);
        marker.bindPopup("<div class='font-bold text-sm text-gray-900 text-center'><?= esc($lokasi['nama_lokasi']) ?></div>").openPopup();

        // 1. Event dragend marker (Update input saat marker ditarik)
        marker.on('dragend', function(e) {
            var position = marker.getLatLng();
            $('#Latitude').val(position.lat);
            $('#Longitude').val(position.lng);
        });

        // 2. Event map click (Pindah marker & update input saat peta diklik)
        map.on('click', function(e) {
            marker.setLatLng(e.latlng);
            $('#Latitude').val(e.latlng.lat);
            $('#Longitude').val(e.latlng.lng);
        });
    });
</script>