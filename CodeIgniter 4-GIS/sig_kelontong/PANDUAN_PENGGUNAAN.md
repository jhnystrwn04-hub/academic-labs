# PANDUAN PENGGUNAAN — SISTEM GIS TOKO KELONTONG
### Pemetaan Toko Kelontong Wilayah Kisaran & Tanjungbalai | CodeIgniter 4

---

## 1. CARA MENJALANKAN APLIKASI

### Prasyarat
- XAMPP (versi 8.x atau lebih baru) sudah terinstall
- PHP >= 8.1 tersedia di PATH sistem
- Browser modern (Google Chrome, Firefox, Edge)

### Langkah-Langkah

**Step 1 — Jalankan MySQL via XAMPP**
1. Buka aplikasi **XAMPP Control Panel**
2. Klik tombol **Start** pada baris **MySQL**
3. Pastikan status berubah menjadi hijau (Running)
4. *(Opsional)* Klik Start pada Apache jika ingin akses phpMyAdmin lewat browser biasa

**Step 2 — Siapkan Database**
1. Buka browser, akses `http://localhost/phpmyadmin`
2. Klik **New** di panel kiri, buat database baru bernama: `db_gis_kelontong`
3. Klik **Create**

**Step 3 — Konfigurasi .env**
1. Pastikan file `.env` sudah ada di root project
2. Pastikan konfigurasi berikut sudah benar:
```
CI_ENVIRONMENT = development
database.default.hostname = localhost
database.default.database = db_gis_kelontong
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
```

**Step 4 — Buka Terminal di Folder Project**
1. Buka **File Explorer**, navigasi ke folder project (mis. `D:\Joki\UAS\GIS\project-kosong - Salin`)
2. Klik pada address bar, ketik `cmd` lalu tekan Enter
3. Terminal terbuka di folder yang tepat

**Step 5 — Jalankan Migration & Seeder**
```bash
php spark migrate
php spark db:seed UserSeeder
php spark db:seed LokasiSeeder
```

**Step 6 — Jalankan Server**
```bash
php spark serve
```
Output yang muncul:
```
CodeIgniter development server started on http://localhost:8080
```

**Step 7 — Buka Aplikasi**
- Buka browser dan akses: **http://localhost:8080**
- Sistem akan otomatis redirect ke halaman login

---

## 2. AKUN LOGIN

### Akun Default

| Role | Email | Password | Hak Akses |
|------|-------|----------|-----------|
| **Admin** | admin@gis.com | admin123 | Penuh (CRUD, Laporan, Export) |
| **Pengguna** | user@gis.com | user123 | Hanya lihat (Peta, Data) |

### Cara Daftar Akun Baru
1. Pada halaman login, klik link **"Daftar di sini"** di bagian bawah form
2. Isi formulir:
   - **Nama Lengkap**: Nama asli pengguna
   - **Email**: Alamat email valid (belum terdaftar)
   - **Password**: Minimal 6 karakter
   - **Konfirmasi Password**: Harus sama dengan password
3. Klik tombol **"Buat Akun"**
4. Akun baru otomatis mendapat role **Pengguna** (bukan Admin)
5. Login dengan email dan password yang baru didaftarkan

> **Catatan:** Tidak ada cara mendaftar langsung sebagai Admin melalui form register. Role Admin hanya bisa diatur langsung di database oleh pengelola sistem.

---

## 3. ALUR PENGGUNAAN PER ROLE

### 👑 Admin — Panduan Lengkap

1. **Login** menggunakan `admin@gis.com` / `admin123`
2. Setelah login, diarahkan ke **Dashboard** yang menampilkan statistik lokasi
3. **Melihat Peta Toko Kelontong:**
   - Klik menu **Kelola Lokasi → Peta Toko Kelontong**
   - Gunakan dropdown untuk filter wilayah (Kisaran / Tanjungbalai)
   - Klik marker untuk melihat detail popup
   - Klik tombol **"+ Tambah Lokasi"** (tombol floating kanan bawah peta) untuk langsung input data baru
4. **Mengelola Data Lokasi:**
   - Klik menu **Kelola Lokasi → Data Lokasi**
   - Gunakan kotak pencarian untuk mencari toko berdasarkan nama atau alamat
   - Klik **Ubah** untuk mengedit data lokasi yang ada
   - Klik **Hapus** (konfirmasi dulu) untuk menghapus data
5. **Menambah Lokasi Baru:**
   - Klik menu **Kelola Lokasi → Input Lokasi**
   - Klik pada peta atau drag marker untuk menentukan koordinat (otomatis terisi)
   - Lengkapi semua field (Nama, Alamat, Jam Buka, No. Telepon, Foto)
   - Klik **"Simpan Data →"**
6. **Mencetak & Mengekspor Laporan:**
   - Klik menu **Kelola Lokasi → Laporan**
   - Klik **Cetak** untuk mencetak halaman langsung
   - Klik **↓ PDF** untuk mengunduh file PDF
   - Klik **↓ Excel** untuk mengunduh file XLSX

---

### 👤 Pengguna — Panduan Lengkap

1. **Login** menggunakan `user@gis.com` / `user123` atau akun yang sudah didaftarkan
2. Setelah login, diarahkan ke **Dashboard**
3. **Melihat Peta Toko Kelontong:**
   - Klik menu **Kelola Lokasi → Peta Toko Kelontong**
   - Gunakan dropdown filter wilayah untuk menyaring marker
   - Klik marker di peta untuk melihat info detail toko (nama, alamat, jam buka, telepon, foto)
   - Klik tombol **"Buka Google Maps"** di popup untuk navigasi ke toko tersebut
4. **Melihat Daftar Data:**
   - Klik menu **Kelola Lokasi → Data Lokasi**
   - Gunakan kotak pencarian untuk menemukan toko tertentu
   - Navigasi halaman menggunakan tombol pagination di bawah tabel
5. **Menjelajahi Peta Statis:**
   - Akses menu **Tanpa Database → Peta Statis** dan pilih sub-menu yang diinginkan

> **Catatan:** Pengguna **tidak dapat** melihat tombol Input, Ubah, Hapus, dan Laporan. Menu tersebut disembunyikan secara otomatis berdasarkan role.

---

## 4. PANDUAN TIAP FITUR

### 4.1 Dashboard

Dashboard menampilkan ringkasan informasi sistem setelah login berhasil.

- **Statistik Lokasi:** Menampilkan jumlah total toko kelontong yang terdaftar, dipisah per wilayah (Kisaran dan Tanjungbalai)
- **Sambutan:** Menampilkan nama pengguna yang sedang login beserta role-nya
- **Cara Membaca:** Angka di kartu statistik adalah data real-time dari database. Jika angka 0, berarti belum ada data yang diinput atau migration belum dijalankan

---

### 4.2 Peta Statis

Menu **Tanpa Database → Peta Statis** berisi kumpulan contoh penggunaan Leaflet.js tanpa koneksi database.

| Sub-Menu | Fungsi |
|----------|--------|
| **View Map** | Peta dasar OpenStreetMap. Contoh paling sederhana inisialisasi Leaflet |
| **Base Map** | Demonstrasi pergantian layer basemap (tile layer switching) |
| **Marker** | Menampilkan marker statis di koordinat tertentu dengan popup |
| **Circle** | Menggambar lingkaran radius di atas peta dengan `L.circle()` |
| **Polyline** | Menggambar garis penghubung antar koordinat dengan `L.polyline()` |
| **Polygon** | Menggambar area/wilayah tertutup dengan `L.polygon()` |
| **GeoJSON** | Memuat dan merender data format GeoJSON ke atas peta |
| **Get Coordinate** | Klik di peta → tampilkan koordinat lat/lng dari titik yang diklik |
| **Geolocation** | Deteksi posisi GPS pengguna secara real-time via browser API |

---

### 4.3 Peta Toko Kelontong

Halaman peta interaktif yang menampilkan semua toko kelontong dari database.

**Cara Menggunakan Filter Wilayah:**
1. Di bagian kanan atas halaman, terdapat dropdown **"📍 Semua Wilayah"**
2. Klik dropdown tersebut
3. Pilih salah satu opsi:
   - **Semua Wilayah** — Tampilkan semua marker
   - **Wilayah Kisaran** — Hanya tampilkan toko di Kisaran (latitude > 2.97)
   - **Wilayah Tanjungbalai** — Hanya tampilkan toko di Tanjungbalai (latitude ≤ 2.97)
4. Filter bekerja secara instan **tanpa reload halaman**

**Cara Membuka Popup Info Toko:**
1. Klik pada marker (ikon pin merah) di atas peta
2. Popup akan muncul berisi: foto toko, nama, alamat, jam buka, nomor telepon, dan koordinat

**Cara Buka di Google Maps:**
1. Buka popup marker seperti langkah di atas
2. Klik tombol biru **"Buka Google Maps"** di bagian bawah popup
3. Browser akan membuka tab baru menuju Google Maps dengan koordinat toko tersebut

---

### 4.4 Data Lokasi

Halaman tabel yang menampilkan semua data toko dengan fitur pencarian dan paginasi.

**Cara Mencari Data:**
1. Ketik nama toko atau bagian alamat di kotak **"Cari nama atau alamat toko..."**
2. Klik tombol **"Cari"** atau tekan Enter
3. Tabel akan memfilter dan menampilkan hasil pencarian
4. Klik **"Reset"** untuk menghapus filter dan menampilkan semua data kembali

**Cara Navigasi Halaman (Pagination):**
1. Di bawah tabel, terdapat tombol navigasi halaman
2. Klik nomor halaman atau tombol `«` / `»` untuk berpindah halaman
3. Setiap halaman menampilkan maksimal **10 data**

---

### 4.5 Input Lokasi *(Khusus Admin)*

Halaman form dengan peta interaktif untuk menambah data toko baru.

**Cara Menentukan Koordinat via Klik Peta:**
1. Lihat panel peta di sebelah kiri
2. Klik pada titik peta yang diinginkan
3. Marker akan berpindah ke titik yang diklik
4. Field **Latitude** dan **Longitude** di form kanan otomatis terisi

**Cara Menentukan Koordinat via Drag Marker:**
1. Klik dan tahan marker merah di atas peta
2. Geser (drag) ke posisi yang diinginkan
3. Lepaskan klik
4. Field **Latitude** dan **Longitude** otomatis terupdate

**Cara Upload Foto:**
1. Klik area input **"Foto Lokasi"**
2. Pilih file gambar dari komputer (format JPG atau PNG, maksimal 2MB)
3. Nama file foto asli tidak disimpan; sistem akan memberi nama acak otomatis
4. Foto akan tersimpan di folder `public/foto/`

**Mengisi Form:**
1. Isi **Nama Toko**, **Alamat**, **Jam Buka**, **No. Telepon**, dan **Foto**
2. Pastikan Latitude & Longitude sudah terisi (via klik/drag marker di peta)
3. Klik **"Simpan Data →"**
4. Jika ada field yang kosong, validasi akan menampilkan pesan error di bawah field tersebut

---

### 4.6 Edit Lokasi *(Khusus Admin)*

Halaman untuk mengubah data toko yang sudah ada, strukturnya identik dengan form Input.

- **Foto Lama** ditampilkan sebagai preview kecil di atas tombol pilih file
- Jika tidak memilih foto baru → foto lama tetap dipakai (tidak perlu upload ulang)
- Jika memilih foto baru → foto lama di server akan **dihapus otomatis** dan diganti foto baru
- Koordinat bisa diubah dengan klik peta atau drag marker, posisi awal marker adalah koordinat data yang sedang diedit

---

### 4.7 Laporan *(Khusus Admin)*

Halaman laporan menampilkan semua data dalam format tabel yang siap cetak.

**Cara Mencetak (Print Browser):**
1. Klik tombol **"🖨 Cetak"**
2. Dialog print browser akan muncul
3. Pilih printer atau simpan sebagai PDF bawaan browser
4. Tombol dan menu sidebar otomatis **disembunyikan** saat dicetak (CSS `@media print`)

**Cara Export PDF:**
1. Klik tombol **"↓ PDF"**
2. File PDF akan otomatis terunduh dengan nama: `laporan_kelontong_YYYYMMDD.pdf`
3. Format kertas: A4 Landscape

**Cara Export Excel:**
1. Klik tombol **"↓ Excel"**
2. File XLSX akan otomatis terunduh dengan nama: `laporan_kelontong_YYYYMMDD.xlsx`
3. Kolom yang tersedia: No, Nama Toko, Alamat, Jam Buka, No. Telepon, Latitude, Longitude

---

## 5. STRUKTUR DATABASE

### Tabel `tbl_lokasi`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id_lokasi` | INT(11) UNSIGNED AUTO_INCREMENT | Primary Key |
| `nama_lokasi` | VARCHAR(255) NOT NULL | Nama toko kelontong |
| `alamat_lokasi` | TEXT NOT NULL | Alamat lengkap toko |
| `latitude` | DECIMAL(10,8) NOT NULL | Koordinat garis lintang |
| `longitude` | DECIMAL(11,8) NOT NULL | Koordinat garis bujur |
| `foto_lokasi` | VARCHAR(255) NULL DEFAULT 'default.jpg' | Nama file foto |
| `jam_buka` | VARCHAR(50) NULL | Jam operasional toko |
| `no_telepon` | VARCHAR(20) NULL | Nomor telepon toko |
| `created_at` | DATETIME NULL | Waktu data dibuat |
| `updated_at` | DATETIME NULL | Waktu data diperbarui |

### Tabel `tbl_users`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| `id_user` | INT(11) UNSIGNED AUTO_INCREMENT | Primary Key |
| `nama` | VARCHAR(100) NOT NULL | Nama lengkap pengguna |
| `email` | VARCHAR(100) NOT NULL UNIQUE | Email untuk login |
| `password` | VARCHAR(255) NOT NULL | Hash bcrypt password |
| `role` | ENUM('admin','pengguna') DEFAULT 'pengguna' | Hak akses |
| `created_at` | DATETIME NULL | Waktu akun dibuat |
| `updated_at` | DATETIME NULL | Waktu akun diperbarui |

---

## 6. TEKNOLOGI YANG DIGUNAKAN

| Library / Framework | Versi | Fungsi |
|--------------------|-------|--------|
| **CodeIgniter 4** | 4.x | Framework PHP backend utama (MVC) |
| **Leaflet.js** | 1.9.4 | Rendering peta interaktif di browser |
| **Bootstrap** | 4.x (Stisla) | Framework CSS untuk tampilan UI |
| **Stisla Template** | 2.2.0 | Admin dashboard template berbasis Bootstrap |
| **jQuery** | 3.7.1 | Manipulasi DOM dan event handling JavaScript |
| **Font Awesome** | 5.x | Icon library untuk ikon di seluruh tampilan |
| **Dompdf** | ^2.0 | Generate dan stream dokumen PDF dari HTML |
| **PhpSpreadsheet** | ^1.29 | Generate dan stream dokumen Excel (XLSX) |
| **MySQL / MariaDB** | 8.x | Database manajemen sistem |
| **OpenStreetMap** | - | Tile layer peta gratis (basemap default) |
| **Google Maps Tiles** | - | Basemap alternatif (Streets, Hybrid, Sat, Terrain) |
| **CartoDB** | - | Basemap alternatif tema gelap |
| **Esri World Imagery** | - | Basemap citra satelit dari Esri |

---

## 7. TANYA JAWAB DOSEN — 25 PERTANYAAN & JAWABAN

---

**Q1: Jelaskan pola MVC di project ini dengan contoh nyata!**

**Jawab:**
Di project ini, saya mengimplementasikan pola MVC (Model-View-Controller) secara penuh menggunakan CodeIgniter 4. **Model** diwakili oleh `app/Models/ModelLokasi.php` yang bertugas berkomunikasi dengan tabel `tbl_lokasi` di database — di sini saya meletakkan semua query seperti `getAllData()`, `searchData()`, dan `getDataById()`. **Controller** diwakili oleh `app/Controllers/Lokasi.php` yang menjadi penghubung antara model dan view — misalnya method `index()` memanggil `$this->model->searchData()` lalu hasilnya dikirim ke view. **View** diwakili oleh file-file di `app/Views/lokasi/` seperti `v_data_lokasi.php` yang hanya bertugas menampilkan data ke pengguna tanpa logika bisnis. Pemisahan ini membuat kode lebih rapi, mudah dirawat, dan setiap bagian bisa diubah secara independen.

---

**Q2: Bagaimana cara kerja login dan pembedaan role?**

**Jawab:**
Proses login ditangani oleh `app/Controllers/Auth.php` method `prosesLogin()`. Ketika pengguna mengisi email dan password, sistem mencari data pengguna berdasarkan email di tabel `tbl_users` menggunakan `ModelUser`. Jika ditemukan, password yang diinput diverifikasi menggunakan fungsi `password_verify()` PHP terhadap hash bcrypt yang tersimpan di database. Jika cocok, data pengguna (termasuk kolom `role`) disimpan ke dalam Session CI4. Di setiap halaman yang memerlukan pembatasan, controller mengecek `session()->get('role')` — jika bukan `admin`, redirect ke halaman yang sesuai. Di sisi view, saya menggunakan kondisi `<?php if(session('role') == 'admin'): ?>` untuk menampilkan atau menyembunyikan tombol Tambah, Ubah, dan Hapus.

---

**Q3: Kenapa tidak ada tombol pilih "Login sebagai Admin"?**

**Jawab:**
Saya sengaja tidak membuat tombol semacam itu karena merupakan celah keamanan yang sangat besar. Jika ada tombol "Login sebagai Admin", siapapun bisa memilih langsung menjadi admin tanpa autentikasi. Dalam sistem nyata, pembedaan role harus berdasarkan data di database, bukan pilihan pengguna sendiri. Di project ini, role ditentukan oleh kolom `role` di tabel `tbl_users` yang hanya bisa diubah langsung oleh administrator database — bukan oleh pengguna melalui antarmuka. Desain ini mengikuti prinsip keamanan "least privilege" di mana pengguna hanya mendapat akses sesuai yang telah ditetapkan oleh sistem.

---

**Q4: Jelaskan cara Leaflet.js menampilkan peta!**

**Jawab:**
Di project ini, saya menggunakan Leaflet.js versi 1.9.4 yang dimuat melalui CDN di `v_template.php`. Cara kerjanya dimulai dengan membuat objek peta menggunakan `L.map('map')` yang mengikat peta ke elemen HTML dengan id `map`. Selanjutnya, saya menambahkan tile layer (basemap) menggunakan `L.tileLayer()` dengan URL template dari provider seperti OpenStreetMap — URL ini berisi placeholder `{z}/{x}/{y}` yang secara otomatis diganti oleh Leaflet sesuai level zoom dan posisi tampilan. Leaflet kemudian mengunduh potongan gambar (tiles) dari server provider dan menyusunnya menjadi tampilan peta yang mulus. Untuk marker, saya menggunakan `L.marker([lat, lng]).addTo(map)` dan untuk popup digunakan `marker.bindPopup(htmlContent)`.

---

**Q5: Apa perbedaan 7 basemap yang tersedia?**

**Jawab:**
Di halaman peta (input, edit, dan pemetaan), saya menyediakan 7 pilihan basemap via Leaflet Layer Control. **OpenStreetMap** adalah peta komunitas open-source dengan tampilan standar. **Google Streets** menampilkan peta jalan bergaya Google Maps. **Google Hybrid** menggabungkan citra satelit dengan label jalan di atasnya. **Google Satellite** menampilkan murni foto udara/satelit tanpa label. **Google Terrain** menampilkan peta dengan informasi ketinggian dan kontur. **Carto Dark** adalah basemap bertema gelap dari CartoDB yang cocok untuk visualisasi data. **Esri World Imagery** adalah citra satelit resolusi tinggi dari perusahaan GIS Esri. Pengguna dapat berpindah basemap kapan saja melalui tombol layer control di pojok kanan atas peta tanpa memuat ulang halaman.

---

**Q6: Bagaimana koordinat lokasi disimpan dan ditampilkan?**

**Jawab:**
Di database, koordinat disimpan dalam dua kolom terpisah: `latitude` bertipe `DECIMAL(10,8)` dan `longitude` bertipe `DECIMAL(11,8)` di tabel `tbl_lokasi`. Tipe DECIMAL dipilih karena koordinat GPS memerlukan presisi desimal yang tinggi (hingga 8 angka di belakang koma). Saat pengguna klik atau drag marker di peta, event JavaScript menangkap nilai `e.latlng.lat` dan `e.latlng.lng` dari Leaflet, lalu mengisinya ke field form menggunakan jQuery `$('#lat').val()` dan `$('#lng').val()`. Nilai ini kemudian dikirim via POST form ke controller, divalidasi, dan disimpan ke database. Saat ditampilkan di peta pemetaan, nilai lat/lng dari PHP di-echo langsung ke dalam JavaScript `L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>])`.

---

**Q7: Jelaskan cara kerja drag marker untuk ambil koordinat!**

**Jawab:**
Saya membuat marker Leaflet dengan opsi `{ draggable: true }` sehingga marker bisa dipindah-pindahkan oleh pengguna. Di project ini, event `dragend` dipasang pada marker: `marker.on('dragend', function(e) { ... })`. Event ini dipicu tepat ketika pengguna melepas marker setelah di-drag. Di dalam callback function, saya mengambil posisi terbaru marker menggunakan `marker.getLatLng()` yang mengembalikan objek dengan properti `.lat` dan `.lng`. Nilai tersebut langsung ditulis ke field form menggunakan jQuery: `$('#lat').val(position.lat)` dan `$('#lng').val(position.lng)`. Dengan cara ini, pengguna cukup drag marker ke posisi toko yang sebenarnya dan koordinat terisi otomatis tanpa perlu input manual.

---

**Q8: Apa itu Filter di CI4 dan bagaimana cara kerjanya di project ini?**

**Jawab:**
Filter di CodeIgniter 4 adalah class yang dieksekusi sebelum atau sesudah controller dijalankan — konsepnya mirip middleware di framework lain. Di project ini, saya menggunakan filter yang tersimpan di `app/Filters/` untuk proteksi halaman. Filter autentikasi mengecek apakah session `id_user` ada; jika tidak ada (belum login), pengguna langsung di-redirect ke halaman login sebelum controller sempat dieksekusi. Filter role admin mengecek apakah `session('role')` bernilai `admin`; jika tidak, di-redirect ke halaman dashboard. Konfigurasi filter dilakukan di `app/Config/Filters.php` dan didaftarkan di `app/Config/Routes.php` — misalnya route grup `/lokasi/insertData` dilindungi oleh filter `auth` dan `isAdmin` secara bersamaan.

---

**Q9: Bagaimana sistem upload foto bekerja?**

**Jawab:**
Di project ini, upload foto ditangani di method `insertData()` dan `updateData()` pada `app/Controllers/Lokasi.php`. Pertama, file foto diambil dari request menggunakan `$this->request->getFile('foto_lokasi')`. Sebelum diproses, file divalidasi menggunakan rules CI4: `uploaded[foto_lokasi]`, `max_size[foto_lokasi,2048]` (maksimal 2MB), dan `mime_in[foto_lokasi,image/jpg,image/jpeg,image/png]` (hanya JPG dan PNG). Jika valid, saya menggunakan `$foto->getRandomName()` untuk menghasilkan nama file acak yang unik — ini mencegah nama file konflik dan mencegah pengguna menebak nama file orang lain. File kemudian dipindahkan ke folder `public/foto/` menggunakan `$foto->move()`. Nama acak tersebut yang disimpan ke kolom `foto_lokasi` di database.

---

**Q10: Apa validasi yang diterapkan pada form input?**

**Jawab:**
Validasi server-side diterapkan di `app/Controllers/Lokasi.php` menggunakan library Validation bawaan CI4. Untuk form insert, rules yang berlaku adalah: `nama_lokasi` (required), `alamat_lokasi` (required), `latitude` (required), `longitude` (required), `jam_buka` (required), `no_telepon` (required), dan `foto_lokasi` (uploaded, max_size 2MB, mime hanya JPG/PNG). Untuk form update, foto bersifat opsional — aturan foto hanya ditambahkan secara dinamis jika pengguna memilih file baru: `if ($foto && $foto->isValid() && !$foto->hasMoved())`. Jika validasi gagal, controller me-return view yang sama sambil meneruskan objek `$this->validator` ke view, sehingga pesan error ditampilkan langsung di bawah field yang bermasalah menggunakan `$validation->getError('nama_field')`.

---

**Q11: Bagaimana fitur search dan pagination bekerja?**

**Jawab:**
Fitur search bekerja melalui parameter GET di URL: ketika form pencarian di-submit, nilai input dikirim sebagai `?search=keyword`. Di controller `index()`, nilai ini diambil dengan `$this->request->getGet('search')` dan diteruskan ke method `searchData($q, $n)` di `ModelLokasi.php`. Di dalam model, jika `$q` tidak kosong, digunakan `$this->like('nama_lokasi', $q)->orLike('alamat_lokasi', $q)` untuk mencari keyword di dua kolom sekaligus. Pagination diintegrasikan langsung menggunakan method bawaan CI4 Model `$this->paginate(10)` yang otomatis membaca parameter `?page=` dari URL. Objek pager yang dihasilkan dikirim ke view dan di-render menggunakan `$pager->links('default', 'bootstrap_pagination')` yang menggunakan template pager kustom di `app/Views/Pager/bootstrap_pagination.php`.

---

**Q12: Jelaskan cara export PDF dengan Dompdf!**

**Jawab:**
Di project ini, export PDF ditangani oleh method `exportPDF()` di `Lokasi.php` menggunakan library Dompdf. Pertama, saya memanggil `view('lokasi/v_laporan', [..., 'isPdf' => true])` yang mengembalikan HTML sebagai string — variabel `isPdf` digunakan di view untuk menyembunyikan tombol print agar tidak muncul di PDF. String HTML ini kemudian diteruskan ke Dompdf via `$dompdf->loadHtml($html)`. Saya mengkonfigurasi opsi seperti `defaultFont` dan `isRemoteEnabled` (untuk memuat resource eksternal), lalu memanggil `$dompdf->setPaper('A4', 'landscape')` dan `$dompdf->render()` untuk memproses rendering. File PDF kemudian di-stream langsung ke browser menggunakan `$dompdf->stream($namaFile, ['Attachment' => true])` sehingga browser otomatis mendownload file tanpa menyimpannya di server.

---

**Q13: Jelaskan cara export Excel dengan PhpSpreadsheet!**

**Jawab:**
Export Excel ditangani oleh method `exportExcel()` menggunakan library PhpOffice\PhpSpreadsheet. Saya membuat objek `Spreadsheet` baru, mengambil sheet aktif dengan `getActiveSheet()`, lalu mengisi header kolom satu per satu ke baris pertama menggunakan loop `$sheet->setCellValue($col . '1', $header)` dengan incrementing kolom huruf (`A`, `B`, dst). Data dari database diisi baris per baris mulai dari baris ke-2 menggunakan `setCellValue()`. Setelah semua data terisi, saya menerapkan `setAutoSize(true)` pada setiap kolom agar lebar kolom menyesuaikan konten. Terakhir, file di-stream ke browser dengan menset header HTTP `Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet` dan `Content-Disposition: attachment`, lalu `$writer->save('php://output')` mengirim konten file langsung ke browser.

---

**Q14: Apa itu Migration dan Seeder, dan mengapa digunakan?**

**Jawab:**
Migration adalah sistem version control untuk struktur database di CodeIgniter 4. Di project ini, saya membuat dua file migration: `CreateTableLokasi.php` dan `CreateTableUsers.php` di folder `app/Database/Migrations/`. Dengan menjalankan `php spark migrate`, CI4 akan membaca file-file tersebut dan membuat tabel di database secara otomatis tanpa perlu SQL manual. Seeder adalah pelengkap migration yang digunakan untuk mengisi data awal ke tabel. Di project ini, `UserSeeder.php` mengisi 2 akun default (admin dan pengguna) dan `LokasiSeeder.php` mengisi 12 data toko kelontong sebagai data demo. Kombinasi migration dan seeder memungkinkan proyek bisa di-setup ulang di mesin manapun hanya dengan dua perintah terminal, memastikan konsistensi struktur dan data awal.

---

**Q15: Bagaimana keamanan data dijaga di sistem ini?**

**Jawab:**
Di project ini, saya menerapkan beberapa lapisan keamanan. Pertama, **autentikasi berbasis session** — setiap halaman sensitif dilindungi oleh Filter CI4 yang mengecek keberadaan session sebelum controller dieksekusi. Kedua, **password hashing** menggunakan `password_hash($password, PASSWORD_DEFAULT)` yang menghasilkan hash bcrypt sehingga password asli tidak pernah disimpan di database. Ketiga, **validasi input** di semua form — baik tipe data, ukuran file, maupun mime type dicek sebelum data diproses. Keempat, **CSRF protection** via `<?= csrf_field() ?>` di setiap form untuk mencegah Cross-Site Request Forgery. Kelima, semua output data dari database di-escape menggunakan fungsi `esc()` di view untuk mencegah serangan XSS.

---

**Q16: Jelaskan fungsi setiap tabel di database!**

**Jawab:**
Di project ini terdapat dua tabel utama. Tabel **`tbl_users`** berfungsi menyimpan data akun pengguna yang bisa login ke sistem — kolom `role` (ENUM: admin/pengguna) menentukan hak akses yang didapat setelah login, dan kolom `password` menyimpan hash bcrypt agar aman. Tabel **`tbl_lokasi`** adalah tabel inti yang menyimpan semua data toko kelontong yang dipetakan — kolom `latitude` dan `longitude` bertipe DECIMAL(10,8) dan DECIMAL(11,8) menyimpan koordinat geografis presisi tinggi, kolom `foto_lokasi` menyimpan nama file foto yang fisiknya tersimpan di `public/foto/`, serta kolom tambahan `jam_buka` dan `no_telepon` sebagai informasi operasional toko. Kedua tabel menggunakan `useTimestamps = true` sehingga CI4 Model otomatis mengisi `created_at` dan `updated_at`.

---

**Q17: Apa perbedaan Polyline dan Polygon di Leaflet?**

**Jawab:**
Keduanya adalah cara menggambar bentuk geometri di atas peta Leaflet, namun berbeda secara konsep. **Polyline** (`L.polyline()`) adalah garis terbuka yang menghubungkan serangkaian titik koordinat — cocok untuk menggambarkan jalur, rute perjalanan, atau batas yang tidak menutup. **Polygon** (`L.polygon()`) adalah area tertutup di mana titik pertama dan terakhir secara otomatis dihubungkan, membentuk bidang yang bisa diisi warna — cocok untuk menggambarkan wilayah, kawasan, atau batas administrasi. Di halaman peta statis project ini, saya mendemonstrasikan keduanya: Polyline di `v_polyline.php` untuk contoh rute, dan Polygon di `v_polygon.php` untuk contoh area kawasan. Secara teknis, Polygon adalah turunan dari Polyline dengan tambahan penutup area dan fill color.

---

**Q18: Bagaimana fitur Geolocation bekerja?**

**Jawab:**
Fitur Geolocation di halaman `v_geo_location.php` menggunakan Web Geolocation API yang sudah built-in di browser modern. Saya memanfaatkan method `map.locate({setView: true, maxZoom: 16})` dari Leaflet yang secara internal memanggil `navigator.geolocation.getCurrentPosition()` browser. Ketika pengguna mengakses halaman dan mengizinkan permintaan lokasi, browser mengirim permintaan ke perangkat (GPS/WiFi/cell tower triangulation) untuk mendapatkan koordinat. Jika berhasil, event `locationfound` pada peta terpicu dan saya menambahkan marker di posisi pengguna beserta lingkaran akurasi menggunakan `L.circle(e.latlng, e.accuracy)`. Jika pengguna menolak izin, event `locationerror` terpicu dan ditampilkan pesan error yang informatif.

---

**Q19: Bagaimana GeoJSON digunakan di sistem ini?**

**Jawab:**
GeoJSON di halaman `v_geojson.php` di project ini didemonstrasikan sebagai contoh penggunaan format data geospasial standar internasional. GeoJSON adalah format berbasis JSON yang bisa merepresentasikan berbagai tipe geometri: Point, LineString, Polygon, MultiPolygon, dll. Di halaman tersebut, saya mendefinisikan objek GeoJSON langsung di JavaScript yang berisi beberapa fitur (features) dengan tipe geometri dan properti tambahan. Leaflet memuat data GeoJSON menggunakan `L.geoJSON(dataGeoJSON, { onEachFeature: function(feature, layer) { layer.bindPopup(feature.properties.nama) } }).addTo(map)`. Fungsi `onEachFeature` memungkinkan saya menambahkan popup atau styling khusus untuk setiap fitur secara individual berdasarkan propertinya.

---

**Q20: Apa itu Session di CI4 dan bagaimana penggunaannya di sini?**

**Jawab:**
Session di CodeIgniter 4 adalah mekanisme untuk menyimpan data pengguna antar-request HTTP yang pada dasarnya bersifat stateless. Di project ini, session diinisiasi saat login berhasil di `Auth::prosesLogin()` — saya menyimpan data seperti `id_user`, `nama`, `email`, dan `role` menggunakan `session()->set([...])`. Data session ini kemudian dibaca di berbagai bagian aplikasi: `session('role')` untuk cek hak akses, `session('nama')` untuk tampilkan nama di navbar. Untuk flashdata — data yang hanya bertahan satu request — saya menggunakan `session()->setFlashdata('success', 'pesan')` setelah operasi CRUD berhasil, dan dibaca di view menggunakan `session()->getFlashdata('success')`. Saat logout, semua session dihancurkan dengan `session()->destroy()`.

---

**Q21: Kenapa foto disimpan di folder public/foto/?**

**Jawab:**
Foto disimpan di `public/foto/` karena folder `public/` adalah satu-satunya folder yang bisa diakses langsung oleh browser di CodeIgniter 4. Folder `app/`, `vendor/`, dan lainnya berada di atas document root dan tidak bisa diakses via URL secara langsung — ini adalah desain keamanan CI4. Dengan menyimpan foto di `public/foto/`, saya bisa menampilkan gambar langsung menggunakan `base_url('foto/namafile.jpg')` tanpa perlu routing tambahan. Saya menggunakan konstanta `FCPATH` (bukan `APPPATH`) di controller saat proses upload: `$foto->move(FCPATH . 'foto', $namaFoto)` — `FCPATH` menunjuk tepat ke folder `public/`. Penamaan file juga dilakukan secara acak dengan `getRandomName()` untuk mencegah konflik nama dan menghindari enumerasi file oleh pihak yang tidak bertanggung jawab.

---

**Q22: Bagaimana fitur filter wilayah di halaman pemetaan bekerja?**

**Jawab:**
Filter wilayah di `v_pemetaan.php` bekerja sepenuhnya di sisi client (JavaScript/jQuery) tanpa reload halaman atau request ke server. Saat halaman dimuat, semua marker dibuat dari data PHP dan disimpan ke dalam array JavaScript: `var markers = []` beserta informasi wilayah setiap toko. Wilayah ditentukan berdasarkan nilai latitude: jika `lat > 2.97` maka dikategorikan sebagai `kisaran`, sisanya `tanjungbalai` — angka 2.97 dipilih karena secara geografis memisahkan dua kota tersebut. Ketika pengguna mengubah dropdown `#filter-wilayah`, event `change` jQuery menjalankan loop: semua marker dihapus dari peta dengan `map.removeLayer()`, lalu hanya marker yang cocok dengan kategori yang dipilih yang ditambahkan kembali dengan `marker.addTo(map)`. Respons filter terasa instan karena tidak ada komunikasi jaringan sama sekali.

---

**Q23: Jika ingin tambah basemap baru, caranya bagaimana?**

**Jawab:**
Untuk menambah basemap baru, saya hanya perlu dua langkah di file view peta (misalnya `v_input_lokasi.php`). Pertama, tambahkan definisi tile layer baru di blok JavaScript: `var namaBasemap = L.tileLayer('URL_TEMPLATE', { maxZoom: 19, attribution: 'Sumber' })`. URL template bisa didapat dari dokumentasi provider peta (OpenStreetMap, Stamen, MapTiler, dll) dan biasanya memiliki placeholder `{z}/{x}/{y}`. Kedua, tambahkan basemap baru ke dalam objek `baseMaps` yang sudah ada: `var baseMaps = { "OpenStreetMap": osm, ..., "Nama Baru": namaBasemap }` — nama string yang menjadi key akan otomatis muncul sebagai pilihan di Layer Control Leaflet. Tidak perlu mengubah kode lain; Leaflet akan secara otomatis menampilkan nama basemap baru di panel kontrol di pojok kanan atas peta.

---

**Q24: Bagaimana cara hosting aplikasi ini ke server?**

**Jawab:**
Untuk hosting aplikasi CI4 ini ke server production, langkahnya adalah: (1) Upload semua file project ke server via FTP/SFTP atau Git, pastikan folder `public/` dijadikan document root di konfigurasi web server (Apache/Nginx). (2) Di server Apache, pastikan `mod_rewrite` aktif — file `.htaccess` di root project dan `public/.htaccess` sudah ada untuk menangani URL routing CI4. (3) Buat database di server dan import struktur via migration dengan menjalankan `php spark migrate` di server. (4) Ubah file `.env` untuk production: set `CI_ENVIRONMENT = production` dan isi credential database server yang sebenarnya. (5) Pastikan folder `writable/` dan `public/foto/` memiliki izin tulis (chmod 775) agar session dan upload foto berfungsi. (6) Pastikan ekstensi PHP yang dibutuhkan tersedia: `intl`, `mbstring`, `json`, dan `mysqlnd`.

---

**Q25: Apa yang terjadi jika pengguna biasa coba akses halaman admin?**

**Jawab:**
Di project ini, proteksi dilakukan di dua lapisan. Lapisan pertama adalah **Filter CI4** yang terdaftar di `app/Config/Filters.php` — filter `isAdmin` mencegat request sebelum controller dieksekusi sama sekali, dan jika session role bukan 'admin', pengguna langsung di-redirect ke halaman dashboard dengan flashdata pesan peringatan. Lapisan kedua adalah **kondisi di view** — tombol Tambah, Ubah, Hapus, dan link Laporan di-wrap dengan `<?php if(session('role') == 'admin'): ?>` sehingga bahkan URL-nya tidak terlihat oleh pengguna biasa. Jika pengguna biasa mencoba mengakses URL seperti `localhost:8080/Lokasi/inputLokasi` secara manual di address bar, filter akan menangkapnya dan menolak akses sebelum sampai ke controller. Sistem ini memastikan tidak ada bypass keamanan melalui manipulasi URL.

---

## 8. TROUBLESHOOTING

### ❌ Halaman Putih / Error 404

**Gejala:** Browser menampilkan halaman kosong atau "404 Not Found"

**Solusi:**
1. Pastikan `php spark serve` sudah berjalan dan akses via `http://localhost:8080` (bukan `localhost:80`)
2. Cek file `.env` — pastikan `CI_ENVIRONMENT = development` agar error ditampilkan
3. Pastikan URL sudah benar, misalnya `http://localhost:8080/Lokasi` (perhatikan huruf kapital)
4. Cek `app/Config/Routes.php` apakah route yang diakses sudah terdaftar
5. Jika menggunakan Apache, pastikan `mod_rewrite` aktif dan file `.htaccess` ada

---

### ❌ Foto Tidak Tampil

**Gejala:** Gambar toko menampilkan ikon rusak

**Solusi:**
1. Pastikan folder `public/foto/` ada dan sudah berisi file `default.jpg`
2. Cek apakah foto berhasil terupload (buka folder `public/foto/` via File Explorer)
3. Pastikan nama file di database cocok dengan nama file di folder `public/foto/`
4. Cek permission folder `public/foto/` — pastikan PHP memiliki hak tulis
5. Jika di hosting, pastikan path FCPATH benar menggunakan `php spark` di root project

---

### ❌ PDF Tidak Ter-download

**Gejala:** Klik tombol PDF tidak terjadi apa-apa atau muncul error

**Solusi:**
1. Pastikan library Dompdf sudah terinstall: `composer require dompdf/dompdf`
2. Cek apakah namespace `use Dompdf\Dompdf; use Dompdf\Options;` ada di `Lokasi.php`
3. Pastikan tidak ada output HTML sebelum `$dompdf->stream()` dipanggil (tidak ada `echo` atau spasi di luar PHP tag)
4. Jika error "Class not found", jalankan `composer dump-autoload`
5. Cek memory limit PHP di `php.ini` — Dompdf membutuhkan minimal 128MB

---

### ❌ Excel Tidak Ter-download

**Gejala:** Klik tombol Excel tidak ada respons atau file rusak

**Solusi:**
1. Pastikan library PhpSpreadsheet terinstall: `composer require phpoffice/phpspreadsheet`
2. Cek namespace `use PhpOffice\PhpSpreadsheet\Spreadsheet;` dan `use PhpOffice\PhpSpreadsheet\Writer\Xlsx;`
3. Pastikan tidak ada output apapun sebelum `header()` dipanggil — ini menyebabkan file XLSX rusak
4. Jalankan `composer dump-autoload` jika terjadi error "Class not found"
5. Cek apakah PHP extension `zip` aktif — PhpSpreadsheet membutuhkannya untuk format XLSX

---

### ❌ Peta Tidak Muncul

**Gejala:** Area peta tampil kosong (abu-abu) atau tidak ada tile yang dimuat

**Solusi:**
1. Pastikan koneksi internet aktif — tile basemap diambil dari server eksternal
2. Cek browser console (F12) apakah ada error JavaScript
3. Pastikan Leaflet.js berhasil dimuat — cek di DevTools tab Network
4. Pastikan elemen `<div id="map">` memiliki tinggi yang terdefinisi (height: 88vh sudah ada)
5. Pastikan `leaflet.js` dimuat SETELAH jQuery di `v_template.php`
6. Jika menggunakan HTTPS, basemap Google Maps tidak bisa dimuat via HTTP — gunakan OpenStreetMap sebagai default

---

### ❌ Session Tidak Tersimpan / Selalu Logout

**Gejala:** Setelah login, langsung kembali ke halaman login

**Solusi:**
1. Pastikan folder `writable/session/` ada dan PHP memiliki hak tulis ke folder tersebut
2. Cek konfigurasi session di `app/Config/Session.php` — pastikan `driver` adalah `files`
3. Pastikan tidak ada error PHP yang silent saat proses login (aktifkan `CI_ENVIRONMENT = development`)
4. Cek apakah nama cookie session berubah — bersihkan cookie browser dan coba login ulang
5. Pastikan `session_start()` tidak dipanggil manual (CI4 mengelola session sendiri)

---

### ❌ Migration Error

**Gejala:** `php spark migrate` gagal dengan pesan error

**Solusi:**
1. Pastikan MySQL sudah running di XAMPP dan database `db_gis_kelontong` sudah dibuat
2. Periksa konfigurasi database di `.env` — hostname, username, password, dan nama database
3. Jika error "Table already exists", jalankan `php spark migrate:rollback` lalu `php spark migrate` kembali
4. Jika ada syntax error di file migration, cek kode di `app/Database/Migrations/`
5. Pastikan CI4 memiliki akses ke database: coba `php spark db:connect` untuk verifikasi koneksi

---

*Dokumen ini dibuat sebagai panduan teknis lengkap untuk Sistem GIS Toko Kelontong.*
*Dibuat menggunakan CodeIgniter 4, Leaflet.js, Dompdf, dan PhpSpreadsheet.*
