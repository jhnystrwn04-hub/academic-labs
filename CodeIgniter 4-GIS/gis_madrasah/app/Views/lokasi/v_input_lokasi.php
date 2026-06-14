<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">Input Data Lokasi Baru</h2>
    <p class="text-sm text-gray-500 dark:text-gray-400">Tambahkan titik lokasi Madrasah/MIS baru dengan mengklik peta atau menyeret marker.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Map Section -->
    <div class="lg:col-span-2">
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden h-full flex flex-col">
            <div class="p-4 border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/50 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Pilih Titik Lokasi</h3>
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
                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">Formulir Informasi</h3>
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

                <?= form_open_multipart('Lokasi/simpan') ?>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Nama Lokasi <span class="text-red-500">*</span></label>
                        <input type="text" name="nama_lokasi" class="w-full bg-gray-50 dark:bg-gray-900 border <?= validation_show_error('nama_lokasi') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-900 dark:text-white rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-shadow" value="<?= old('nama_lokasi') ?>" placeholder="Misal: MIS Al-Washliyah">
                        <?php if(validation_show_error('nama_lokasi')): ?>
                            <p class="mt-1 text-xs text-red-500"><?= validation_show_error('nama_lokasi') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Alamat Lokasi <span class="text-red-500">*</span></label>
                        <textarea name="alamat_lokasi" rows="3" class="w-full bg-gray-50 dark:bg-gray-900 border <?= validation_show_error('alamat_lokasi') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-900 dark:text-white rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500/50 transition-shadow" placeholder="Jalan, Kelurahan, Kecamatan..."><?= old('alamat_lokasi') ?></textarea>
                        <?php if(validation_show_error('alamat_lokasi')): ?>
                            <p class="mt-1 text-xs text-red-500"><?= validation_show_error('alamat_lokasi') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Latitude <span class="text-red-500">*</span></label>
                            <input type="text" name="latitude" id="Latitude" class="w-full bg-gray-100 dark:bg-gray-800 border <?= validation_show_error('latitude') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-600 dark:text-gray-400 font-mono text-sm rounded-xl px-3 py-2.5 cursor-not-allowed" value="<?= old('latitude') ?>" readonly placeholder="Otomatis">
                            <?php if(validation_show_error('latitude')): ?>
                                <p class="mt-1 text-xs text-red-500"><?= validation_show_error('latitude') ?></p>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Longitude <span class="text-red-500">*</span></label>
                            <input type="text" name="longitude" id="Longitude" class="w-full bg-gray-100 dark:bg-gray-800 border <?= validation_show_error('longitude') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> text-gray-600 dark:text-gray-400 font-mono text-sm rounded-xl px-3 py-2.5 cursor-not-allowed" value="<?= old('longitude') ?>" readonly placeholder="Otomatis">
                            <?php if(validation_show_error('longitude')): ?>
                                <p class="mt-1 text-xs text-red-500"><?= validation_show_error('longitude') ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-1">Foto Lokasi <span class="text-red-500">*</span></label>
                        <input type="file" name="foto_lokasi" accept="image/*" class="w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 dark:file:bg-gray-700 dark:file:text-gray-300 hover:file:bg-blue-100 dark:hover:file:bg-gray-600 transition-colors border <?= validation_show_error('foto_lokasi') ? 'border-red-500' : 'border-gray-200 dark:border-gray-700' ?> rounded-xl p-1 bg-white dark:bg-gray-900">
                        <p class="text-[10px] text-gray-400 mt-1 uppercase tracking-wide">Format JPG/PNG, Maks 2MB</p>
                        <?php if(validation_show_error('foto_lokasi')): ?>
                            <p class="mt-1 text-xs text-red-500"><?= validation_show_error('foto_lokasi') ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="flex gap-3 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl py-3 flex items-center justify-center gap-2 transition-colors shadow-sm shadow-blue-500/30">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Simpan Data
                        </button>
                        <button type="reset" class="px-6 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 font-medium rounded-xl transition-colors">
                            Reset
                        </button>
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

        // Default koordinat Kisaran
        var defaultLat = 2.9836267951872615;
        var defaultLng = 99.62783500071109;

        // Inisialisasi Peta
        var map = L.map('map', {
            center: [defaultLat, defaultLng],
            zoom: 14,
            layers: [defaultLayer]
        });

        // Marker awal (Draggable)
        var marker = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(map);

        // Jika value input kosong, isi dengan koordinat default
        if ($('#Latitude').val() == '') {
            $('#Latitude').val(defaultLat);
            $('#Longitude').val(defaultLng);
        } else {
            // Jika validasi form gagal, kembalikan posisi marker ke input lama (old value)
            var oldLat = $('#Latitude').val();
            var oldLng = $('#Longitude').val();
            marker.setLatLng([oldLat, oldLng]);
            map.setView([oldLat, oldLng], 14);
        }

        // 1. Event dragend marker (Update input saat marker selesai ditarik)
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