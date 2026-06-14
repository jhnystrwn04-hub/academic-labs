# PANDUAN PENGGUNAAN — SISTEM GIS TOKO BUAH
**Wilayah Kisaran & Tanjungbalai | CodeIgniter 4**

---

## 1. CARA MENJALANKAN APLIKASI
Berikut adalah langkah-langkah lengkap untuk menjalankan aplikasi ini di komputer lokal Anda:
1. Pastikan Anda telah menginstal **XAMPP** dan **Composer**.
2. Buka XAMPP Control Panel, lalu klik **Start** pada modul **Apache** dan **MySQL**.
3. Buka *Command Prompt* atau *Terminal* (bisa menggunakan terminal di VS Code).
4. Arahkan *directory* aktif terminal ke dalam folder *project* ini (`cd path/ke/folder/sig_toko-buah`).
5. Ketik perintah: `php spark serve` lalu tekan Enter.
6. Buka *browser* pilihan Anda (Chrome/Firefox/Edge) dan akses URL: `http://localhost:8080`.

---

## 2. AKUN LOGIN
Aplikasi ini mendukung dua tipe hak akses (*role*): **Admin** dan **Pengguna**. Berikut adalah daftar akun bawaan (*default*) yang sudah di-seed ke dalam sistem:

**Akun Admin:**
- **Email:** `admin@mail.com`
- **Password:** `admin123`

**Akun Pengguna Biasa:**
- **Email:** `pengguna@mail.com`
- **Password:** `user123`

**Cara Mendaftar Akun Baru:**
1. Di halaman Login, klik tulisan **"Belum punya akun? Daftar di sini"**.
2. Isi Nama Lengkap, Email aktif, dan Password (minimal 6 karakter).
3. Ulangi Password pada kolom "Konfirmasi Password".
4. Klik **Buat Akun**. Akun yang baru didaftarkan secara otomatis akan mendapatkan hak akses (role) sebagai **Pengguna** biasa.

---

## 3. ALUR PENGGUNAAN PER ROLE

### A. Role Admin
Admin memiliki akses kontrol penuh terhadap seluruh fitur dan manajemen data.
1. **Login** menggunakan akun Admin.
2. Anda akan diarahkan otomatis ke **Dashboard** untuk melihat statistik ringkasan toko buah.
3. Gunakan menu **Manajemen Data > Data Lokasi** untuk mengelola seluruh data. Anda bisa melakukan Tambah, Edit, dan Hapus (CRUD).
4. Pilih **Manajemen Data > Laporan** untuk mencetak data langsung atau men-downloadnya dalam format PDF & Excel.
5. Gunakan menu **Pemetaan GIS > Pemetaan Toko Buah** untuk melihat keseluruhan data dalam bentuk visualisasi peta interaktif.
6. Untuk mengubah profil nama dan password, Anda dapat masuk ke menu **Pengaturan > Profil**.

### B. Role Pengguna
Pengguna biasa hanya memiliki akses untuk melihat (*view*) dan mencetak data, tanpa akses mengubah struktur data.
1. **Login** menggunakan akun Pengguna.
2. Setelah sukses login, Anda akan langsung diarahkan ke halaman **Pemetaan Toko Buah** (bukan dashboard).
3. Anda dapat mengklik *marker* (penanda) di peta untuk memunculkan kotak informasi toko buah tersebut.
4. Anda bisa mengakses menu **Data Lokasi** untuk melihat tabel data toko buah, serta melakukan pencarian lokasi spesifik.
5. Anda tetap bisa melakukan pencetakan **Laporan**, namun menu aksi Tambah, Edit, dan Hapus (beserta Dashboard) **tidak akan terlihat** di akun Anda.
6. Anda bisa mengubah nama akun Anda via **Pengaturan > Profil**.

---

## 4. PANDUAN TIAP FITUR

### 4.1 Dashboard
Dashboard (khusus Admin) menampilkan ringkasan data.
- **Top Cards**: Menampilkan total keseluruhan toko buah, rincian per lokasi (Kisaran dan Tanjungbalai), serta penunjuk tanggal *real-time*.
- **Carousel Detail**: Di sisi kiri terdapat panel geser interaktif berisi detail dan foto tiap toko.
- **Interactive Map Sync**: Di sisi kanan terdapat Peta. Ketika Anda menggeser (*next/prev*) *Carousel*, peta di kanannya akan otomatis bergeser (*flyTo*) melacak koordinat titik toko yang sedang ditampilkan.

### 4.2 Peta Statis (Pembelajaran Tanpa DB)
Terdapat pada menu "Fitur GIS Dasar" di Sidebar. Memuat 9 modul independen *Leaflet.js*:
- **View Map:** Menampilkan peta dasar biasa tanpa titik.
- **Base Map:** Menampilkan peta dengan kemampuan berganti tema (*layer* / *basemap*).
- **Marker:** Cara dasar membuat satu *marker* (pin biru) di peta statis.
- **Circle:** Menampilkan peta beserta objek lingkaran radius transparan.
- **Polyline:** Menampilkan peta dengan garis lintasan yang menghubungkan beberapa titik (cocok untuk menggambar rute jalan).
- **Polygon:** Menampilkan peta dengan area segi tertutup (cocok untuk menggambar batas wilayah desa/kecamatan).
- **GeoJSON:** Menampilkan data JSON eksternal yang di-parsing menjadi objek *vector* peta.
- **Get Coordinate:** Fitur untuk mendapatkan titik Latitude dan Longitude secara *real-time* saat sembarang tempat di peta di-klik.
- **Geolocation:** Menemukan lokasi GPS pengguna (*browser location*) dengan satu kali klik.

### 4.3 Peta Toko Buah (Pemetaan Utama)
- **Titik Marker Interaktif:** Terdapat *marker* kustom (pin toko buah) menyebar di wilayah Kisaran dan Tanjungbalai. Klik salah satu *marker* untuk memunculkan popup berisi nama, foto, dan tombol "Rute Google Maps".
- **Buka Rute Google Maps:** Di dalam setiap *popup marker*, terdapat tombol yang jika diklik akan membuka tab baru ke Google Maps dan membuat *route* arah menuju lokasi tersebut.
- **Filter Wilayah:** Di bawah Peta terdapat beberapa tombol kotak (Semua, Kisaran, Tanjungbalai). Klik untuk menyaring *marker* hanya di wilayah tersebut (memanfaatkan filter kategori teks "Kisaran/Tanjungbalai" secara JS).

### 4.4 Data Lokasi
- **Search (Pencarian):** Masukkan nama toko atau alamat di baris input lalu tekan Enter. Anda juga bisa menggunakan *Live Search* di *Navbar* atas tanpa harus menekan Enter.
- **Pagination:** Jika data lebih dari 10, data sisanya akan dipindah ke Halaman 2, 3, dst (navigasi nomor ada di sudut kanan bawah tabel).

### 4.5 Input Lokasi (Tambah Data)
- Buka form di "Tambah Data".
- **Klik Peta / Drag Marker:** Anda tidak perlu mengetik Latitude dan Longitude. Cukup **Klik** lokasi yang dituju di mini-map atau **Geser (*drag*) marker** yang ada, maka koordinat di *textbox* akan terisi otomatis!
- **Upload Foto:** Tekan tombol unggah foto, pilih gambar `.jpg` atau `.png`. Jika dikosongkan, sistem akan mengisinya dengan ilustrasi *no-image*.

### 4.6 Edit Lokasi
- Di menu Data Lokasi, klik tombol warna kuning (Ikon Pensil).
- Form akan terisi data lama. Peta juga memunculkan pin di titik lama. Anda bisa bebas mengubah teks, menggeser pin lokasi baru, atau sekadar mengganti foto toko buah tersebut.

### 4.7 Laporan (Cetak & Export)
Berada di dalam tabel "Data Lokasi" atau menu tersendiri.
- **Cetak Print:** Mengaktifkan opsi *window.print()* bawaan browser untuk cetak hitam/putih.
- **Export PDF:** Mengunduh dokumen berekstensi `.pdf` yang dibuat menggunakan *library* dompdf lengkap dengan header kop surat dan tanggal cetak yang dinamis.
- **Export Excel:** Mengunduh `.xlsx` dengan *library* PhpSpreadsheet. Seluruh data disajikan secara terstruktur dengan header biru tebal dan *width cell* yang pas secara otomatis.

---

## 5. STRUKTUR DATABASE
Sistem ini menggunakan 2 tabel utama:

**`tbl_users`** (Menyimpan data otentikasi)
- `id_user` (INT, Primary Key, Auto Increment)
- `nama` (VARCHAR 100)
- `email` (VARCHAR 100, Unique)
- `password` (VARCHAR 255)
- `role` (ENUM: 'admin', 'pengguna')
- `created_at` (DATETIME)
- `updated_at` (DATETIME)

**`tbl_lokasi`** (Menyimpan atribut GIS toko)
- `id_lokasi` (INT, Primary Key, Auto Increment)
- `nama_lokasi` (VARCHAR 255)
- `alamat_lokasi` (TEXT)
- `latitude` (DECIMAL 10,8)
- `longitude` (DECIMAL 11,8)
- `foto_lokasi` (VARCHAR 255, Nullable, Default: 'default.jpg')
- `jam_buka` (VARCHAR 50)
- `no_telepon` (VARCHAR 20)
- `created_at` (DATETIME)
- `updated_at` (DATETIME)

---

## 6. TEKNOLOGI YANG DIGUNAKAN
1. **CodeIgniter 4 (PHP Framework):** Versi `4.7.3`. Framework utama yang mengurus backend (MVC), validasi form, dan *routing*.
2. **Leaflet.js:** Versi `1.9.4`. Library *Open Source* JavaScript yang ringan untuk merender peta interaktif, marker, dan manipulasi spasial GIS.
3. **Bootstrap 5:** Kerangka UI untuk mendesain grid, tombol, form, modal, dan layout yang responsif di segala perangkat.
4. **Purple Admin Template:** Tema admin berbahan dasar Bootstrap yang menyuguhkan *sidebar* modern, efek gradasi, dan estetika warna ungu yang elegan.
5. **Dompdf:** Library komposer PHP (`dompdf/dompdf`) untuk melakukan konversi dari kode HTML ke dokumen *Portable Document Format* (PDF).
6. **PhpSpreadsheet:** Library komposer PHP (`phpoffice/phpspreadsheet`) yang memiliki fungsi eksklusif untuk menulis (*write*) dan menghasilkan format *native* `.xlsx` (Excel).
7. **jQuery & AJAX:** Digunakan untuk eksekusi asinkron, seperti implementasi *Live Search API* tanpa me-*refresh* halaman utuh.

---

## 7. TANYA JAWAB DOSEN — 25 SOAL & JAWABAN

**1. Q: Jelaskan pola MVC di project ini dengan contoh nyata!**
A: Di *project* ini, MVC diimplementasikan secara tegas. Contoh nyatanya, `ModelLokasi.php` (Model) menangani pengambilan query ke `tbl_lokasi`. `Lokasi.php` (Controller) menangkap *request* dari *browser*, meminta data ke ModelLokasi, lalu meneruskannya ke *view*. Terakhir, `v_data_lokasi.php` (View) menerima *array* data dari controller dan melooping baris HTML untuk menampilkannya ke antarmuka pengguna.

**2. Q: Bagaimana cara kerja login dan pembedaan role?**
A: Saya menggunakan pengecekan *password hashing* dari fungsi `password_verify()` di `Auth.php`. Jika kata sandi cocok, saya menyimpan data akun termasuk `role` (admin/pengguna) ke dalam variabel *Session*. Di Controller dan View, saya mengecek `session('role')` untuk menyembunyikan tombol "Tambah/Hapus" di tabel jika yang *login* bukanlah admin, serta mengalihkan *routing* default dari halaman Dashboard.

**3. Q: Kenapa tidak ada tombol pilih "Login sebagai Admin"?**
A: Karena aplikasi cerdas tidak meminta hak *role* via input UI yang rawan diakali. Saya merancang sistem untuk mencari *email* pada `tbl_users` lalu membaca secara otomatis kolom `role`-nya. Jadi, perbedaan hak akses ditentukan murni oleh *database*, bukan oleh pilihan dropdown di antarmuka login.

**4. Q: Jelaskan cara Leaflet.js menampilkan peta!**
A: Leaflet merender peta dengan membuat objek kontainer peta melalui perintah `L.map('id_div')` dan menetapkan titik pusat (`setView`). Kemudian, saya menggunakan `L.tileLayer` untuk memanggil gambar pecahan (*tiles*) dari server pemetaan seperti *OpenStreetMap* berdasarkan koordinat (Z, X, Y), yang akhirnya disatukan membentuk kanvas visual di dalam elemen HTML.

**5. Q: Apa perbedaan 7 basemap yang tersedia?**
A: Saya mengintegrasikan *multiple basemap providers* untuk mengubah "kulit" peta. *OpenStreetMap* (default) bagus untuk jalan standar, *Google Streets* menunjukkan layout jalan versi Google, *Google Satellite* menyorot citra foto udara aslinya, sedangkan *CartoDB Dark* ditaruh khusus untuk efek estetika mode malam (*dark mode*) yang menekankan kontras cerah pada letak marker.

**6. Q: Bagaimana koordinat lokasi disimpan dan ditampilkan?**
A: Di *project* ini, koordinat disimpan dengan tipe data numerik presisi tinggi `DECIMAL(10,8)` untuk *Latitude* dan `DECIMAL(11,8)` untuk *Longitude* di `tbl_lokasi`. Saat pemetaan dipanggil, data ini diteruskan ke format JSON via PHP, di mana JavaScript dari Leaflet membaca `lat` dan `lng` tersebut untuk merender `L.marker` tepat di atas peta spasial.

**7. Q: Jelaskan cara kerja drag marker untuk ambil koordinat!**
A: Pada antarmuka `v_input_lokasi.php`, saya menset opsi marker Leaflet menjadi `{draggable: true}`. Lalu saya mendaftarkan *event listener* `.on('dragend', function(e))`. Saat marker dilepas, JS mengambil titik kordinat barunya dari objek `e.target.getLatLng()` lalu memasukkan angka Lat dan Lng secara real-time ke dalam kotak `<input>` HTML *form*.

**8. Q: Apa itu Filter di CI4 dan bagaimana cara kerjanya di project ini?**
A: Filter adalah kelas perantara (*middleware*) yang mengeksekusi kode sebelum atau sesudah controller berjalan. Saya mengimplementasikan filter `AuthFilter.php` di dalam `Config/Filters.php` yang dipasang pada menu Lokasi. Jika pengunjung membuka `/Lokasi` tetapi `session('isLogin')` tidak *true*, filter langsung menggagalkan *request* dan memaksanya *redirect* kembali ke form `/auth/login`.

**9. Q: Bagaimana sistem upload foto bekerja?**
A: Di fungsi `simpan()` controller Lokasi, saya menangkap *file* upload menggunakan metode `$this->request->getFile()`. Saya memvalidasi ekstensi agar tidak ada virus, lalu memanggil method `getRandomName()` untuk menghasilkan nama unik acak demi menghindari tabrakan nama *file*. Terakhir, *file* itu dipindah secara fisik (`move`) ke *folder* `public/foto`.

**10. Q: Apa validasi yang diterapkan pada form input?**
A: Saya memakai sistem *Validation Library* CI4 bawaan yang dikonfigurasi melalui *array*. Form divalidasi dengan atribut ketat seperti `required` untuk semua bidang teks, `valid_email` untuk kolom email, `min_length[6]` untuk *password*, `matches[password]` agar konfirmasi sandi sinkron, dan `is_unique` di *email database* agar tidak ada dua akun dengan email kembar.

**11. Q: Bagaimana fitur search dan pagination bekerja?**
A: Saya menggunakan fungsi `$this->request->getGet('search')` untuk memanipulasi *Query Builder* CI4 agar menjalankan klausul `->like('nama_lokasi')`. Selanjutnya, saya mengaktifkan paginasi bawaan dengan `$builder->paginate(10, 'default')`, yang secara teknis menambahkan limit dan offset MySQL lalu mengembalikan kelas tautan nomor halaman secara UI *Bootstrap*.

**12. Q: Jelaskan cara export PDF dengan dompdf!**
A: Pertama-tama saya merancang kerangka *view* tabel HTML biasa lengkap dengan atribut CSS di `v_laporan_pdf.php`. *Controller* akan menangkap HTML tersebut sebagai sebuah *string*, meload *library* Dompdf, me-rendernya di *engine layout* internal Dompdf (`loadHtml`), menset jenis kertas A4 Landscape, dan terakhir *streaming* sebagai dokumen unduhan berwujud `.pdf`.

**13. Q: Jelaskan cara export Excel dengan PhpSpreadsheet!**
A: Saya menggunakan *library* tingkat tinggi `PhpOffice\PhpSpreadsheet`. Di dalam *Controller*, saya menginisialisasi objek `new Spreadsheet()`, mengisi kolom A1 sampai G1 dengan judul, lalu melakukan iterasi (*looping foreach*) data lokasi mulai dari baris ke-4. Agar terlihat profesional, saya injeksikan perintah `getStyle` untuk mewarnai *header* dan *auto-size column*. File diakhiri dengan `writer(Xlsx)` yang dikirim ke *header browser* pengguna.

**14. Q: Apa itu Migration dan Seeder, dan mengapa digunakan?**
A: Migration adalah alat *version control* untuk struktur basis data, sehingga saya bisa membangun `tbl_lokasi` menggunakan skrip PHP berbasis *Forge* tanpa harus menyentuh phpMyAdmin. Seeder adalah alat penyuntikan data awal; di project ini, saya memakai `UserSeeder` untuk menyuntikkan email admin default dan `LokasiSeeder` untuk contoh titik spasial otomatis saat pengerjaan instalasi perdana.

**15. Q: Bagaimana keamanan data dijaga di sistem ini?**
A: Di *project* ini, semua data sandi dilindungi menggunakan algoritma enkripsi ireversibel (`password_hash` dengan algoritma *Bcrypt* internal). Sistem juga menggunakan *Query Builder* CodeIgniter 4 yang secara bawaan menangkal teknik serangan *SQL Injection*. Setiap form dan URL spesifik telah dilindungi menggunakan filter pengecekan status *login*.

**16. Q: Jelaskan fungsi setiap tabel di database!**
A: Hanya ada dua tabel utama. `tbl_users` berfungsi krusial sebagai tempat otentikasi hak identitas mencakup email dan kunci role pengguna. Sedangkan `tbl_lokasi` adalah otak GIS aplikasi yang menyimpan seluruh detail teks informatif tentang tiap toko buah dan koordinat absolut Latitude-Longitude yang siap dilempar ke library pemetaan.

**17. Q: Apa perbedaan Polyline dan Polygon di Leaflet?**
A: Polyline adalah objek geometri yang disusun dari deretan koordinat yang saling menyambung lurus untuk membentuk lintasan garis memanjang (cocok menandakan jalan atau rute antar-toko). Polygon secara fundamental sama, namun titik akhir koordinatnya selalu ditutup ke titik awal pertama, dan menyisakan area blok berwarna di bagian tengahnya (cocok memetakan luasan blok batas desa).

**18. Q: Bagaimana fitur Geolocation bekerja?**
A: Saya memakai *method* `map.locate({setView: true})` murni dari Leaflet.js yang langsung memicu API GPS dari peramban HTML5. Ketika diaktifkan, *browser* akan menanyakan izin berbagi lokasi (*Allow Location*). Jika diizinkan, fitur `onLocationFound` akan mendapatkan koordinat kursor lintang bujur asli milik *device* user, dan peta langsung berpusat melompat ke posisi presisi Anda berada.

**19. Q: Bagaimana GeoJSON digunakan di sistem ini?**
A: GeoJSON saya manfaatkan sebagai format *standard spatial data format*. Alih-alih membuat satu per satu titik garis dengan *hardcode* panjang di JS, Leaflet hanya butuh satu sintaks `L.geoJSON()` untuk membaca seluruh baris vektor titik/pembatasan area kompleks dari sebuah objek berformat *JavaScript Object Notation* yang bersih secara struktur.

**20. Q: Apa itu Session di CI4 dan bagaimana penggunaannya di sini?**
A: *Session* adalah penyimpan data sementara sisi *server* untuk mengikat kunjungan satu *browser* pengguna. Di proyek ini, saya memanggil variabel `session()` global untuk menyimpan array seperti `id_user` dan `role` saat otentikasi sukses. Saya juga memakai `session()->setFlashdata()` agar menampilkan pesan *alert* pop-up sementara yang akan lenyap seketika setelah halaman direfresh.

**21. Q: Kenapa foto disimpan di folder public/foto/?**
A: Di arsitektur CI4, folder `app/` diproteksi untuk logika sistem agar tidak bisa diakses peretas dari URL. Seluruh dokumen tĩnh (*assets*, CSS, JS, gambar) wajib ditempatkan di folder `public/`. Maka saya mengonfigurasi jalur fungsi `$file->move('foto/')` agar hasil unggahan foto pendaftaran lokasi itu memiliki relasi URL eksternal yang sah dan aman ketika dipanggil dari tag `<img src="...">`.

**22. Q: Bagaimana fitur filter wilayah di halaman pemetaan bekerja?**
A: Saya menerapkannya menggunakan pendekatan manipulasi DOM di *Front-End*. Semua *marker* disuntik ke dalam sebuah *array list* milik Leaflet *LayerGroup*. Saat tombol filter ditekan, algoritma JavaScript akan menyapu *array*, mencocokkan *string* "Kisaran" atau "Tanjungbalai" pada variabel alamatnya. Jika cocok, marker tersebut dimasukkan (*addLayer*), dan yang tidak relevan akan disembunyikan sementara (*removeLayer*).

**23. Q: Jika ingin tambah basemap baru, caranya bagaimana?**
A: Saya tinggal mengakses *script* peta spasial di view (seperti di `v_pemetaan.php`). Saya membuat satu *constant layer* memanggil url server *tiles* milik penyedia baru via fungsi `L.tileLayer('URL_Penyedia')`. Terakhir, saya mendaftarkan nama konstanta itu ke dalam JSON konfigurasi objek *Control.Layers* (*Layer Switcher*) agar otomatis muncul jadi pilihan kontrol radionya di pojok peta Leaflet.

**24. Q: Bagaimana cara hosting aplikasi ini ke server?**
A: Secara teknis, folder utama dipindah ke *public_html*. Saya harus menyamakan konfigurasi `baseURL` di file `.env` dengan alamat domain sungguhan. *Database* diekspor di lokal dan diimpor di cPanel hosting (*MySQL Database*), kemudian parameter nama dan kata sandi *database* pada file `.env` harus diperbarui. Karena CI4 butuh versi PHP tertentu, saya juga harus memeriksa pengaturan *PHP Selector* (versi 8.1+) server cPanel.

**25. Q: Apa yang terjadi jika pengguna biasa coba akses halaman admin?**
A: Controller yang mengatur manipulasi krusial (seperti fungsi `simpan()`, `edit()`, atau `hapus()`) semuanya dilindungi dengan pengecekan logika IF berupa `if (session('role') != 'admin')`. Jika ada Pengguna biasa yang mengetik rute itu manual di URL (*URL Forcing*), sistem langsung menolak dan mengeksekusi instruksi `redirect()->to()` memaksanya terlempar kembali tanpa mengeksekusi satu baris manipulasi *database* pun.

---

## 8. TROUBLESHOOTING (PEMECAHAN MASALAH)

**1. Halaman Putih atau Error 404 pada Semua Rute**
- **Penyebab:** Konfigurasi `.htaccess` hilang atau basis URL salah.
- **Solusi:** Pastikan Anda menyalakan aplikasi bukan dari folder langsung di apache, melainkan lewat terminal dengan mengetik perintah sakti: `php spark serve`. Akses di browser melalui alamat port yang disediakan (biasanya *localhost:8080*).

**2. Gambar / Foto Toko Buah Tidak Tampil (Muncul Ikon Error)**
- **Penyebab:** File fisik tidak ada di *folder* `public/foto/` walau namanya terekam di DB, atau *permission* folder bermasalah.
- **Solusi:** Hapus data lokasi lama di tabel lalu unggah ulang dengan foto baru, atau letakkan gambar dengan nama sesuai DB ke folder `public/foto/`. Saat ini sistem sudah dilindungi (*fall-back*) sehingga *error loop* tidak akan terjadi meskipun gambar terhapus.

**3. PDF Tidak Ter-download atau Error Saat Cetak**
- **Penyebab:** *Library* Dompdf belum terinstal di folder `/vendor`.
- **Solusi:** Hentikan *server*, jalankan perintah terminal `composer require dompdf/dompdf` untuk meload repositori terkait, lalu nyalakan ulang server.

**4. Excel Tidak Ter-download (Class PhpSpreadsheet Not Found)**
- **Penyebab:** *Library* PhpSpreadsheet hilang.
- **Solusi:** Jalankan `composer require phpoffice/phpspreadsheet` lalu periksa kembali penempatan `use PhpOffice\PhpSpreadsheet\Spreadsheet;` pada Controller.

**5. Peta Leaflet Berubah Menjadi Layar Abu-Abu Kosong**
- **Penyebab:** Koordinat *Latitude / Longitude* tidak valid (bukan *float*/angka) atau *Internet* terputus. Leaflet tidak dapat memuat koneksi map eksternal dari repositori OpenStreetMap.
- **Solusi:** Pastikan koneksi internet stabil. Periksa koordinat di *database* memastikan bahwa formatnya benar secara desimal angka.

**6. Setelah Login Selalu Kembali Ke Login (Session Tidak Tersimpan)**
- **Penyebab:** *Permission session save path* PHP di XAMPP bermasalah atau Anda mencoba mengakali tipe *header URL*.
- **Solusi:** *Clear Cache* dan Cookies *browser*. Jika berulang, masuk ke `.env`, pastikan parameter konfigurasi `app.sessionDriver` adalah `CodeIgniter\Session\Handlers\FileHandler`.

**7. Saat Migrasi / Seeder Muncul Error CLI MySQL**
- **Penyebab:** Service MySQL di XAMPP belum menyala, nama DB salah, atau ada sisa *table* dari percobaan gagal sebelumnya.
- **Solusi:** Masuk ke phpMyAdmin, hapus (Drop) tabel `tbl_lokasi` dan `tbl_users` lalu ketik `php spark migrate` disusul `php spark db:seed UserSeeder` sekali lagi di CLI baru.
