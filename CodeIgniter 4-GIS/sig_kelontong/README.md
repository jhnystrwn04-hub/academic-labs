# Sistem Informasi Geografis (SIG) Pemetaan Toko Kelontong

Aplikasi **Sistem Informasi Geografis (SIG) Pemetaan Toko Kelontong** untuk wilayah Kisaran dan Tanjungbalai, dibangun menggunakan kerangka kerja (framework) PHP **CodeIgniter 4** dan **Leaflet.js** untuk visualisasi peta.

## Fitur Utama
- **Pemetaan Interaktif:** Menampilkan lokasi toko kelontong di atas peta interaktif.
- **Manajemen Data:** Create, Read, Update, Delete (CRUD) data toko kelontong lengkap dengan titik koordinat (Latitude/Longitude).
- **Laporan:** Export data ke dalam format PDF dan Excel.

## Persyaratan Sistem (Server Requirements)
- PHP versi 8.2 atau lebih baru.
- Ekstensi PHP yang dibutuhkan: `intl`, `mbstring`, `json`, `mysqlnd` (untuk MySQL).

## Cara Instalasi

1. **Clone Repositori:**
   ```bash
   git clone https://github.com/username/sig_kelontong.git
   cd sig_kelontong
   ```

2. **Install Dependencies:**
   Jalankan perintah composer untuk mengunduh semua library yang diperlukan:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (.env):**
   - Salin file `.env.example` dan ubah namanya menjadi `.env`:
     ```bash
     cp .env.example .env
     ```
   - Buka file `.env` menggunakan text editor.
   - Atur `CI_ENVIRONMENT = development` jika Anda menjalankan di tahap pengembangan, atau `production` untuk live server.
   - Sesuaikan konfigurasi koneksi database Anda di dalam file `.env`:
     ```env
     database.default.hostname = localhost
     database.default.database = nama_database_anda
     database.default.username = root
     database.default.password = password_database_anda
     ```

4. **Migrasi dan Seeder (Opsional):**
   Jika repositori ini memiliki file migrasi, Anda dapat menjalankan perintah berikut untuk membangun struktur tabel:
   ```bash
   php spark migrate
   php spark db:seed UserSeeder
   php spark db:seed LokasiSeeder
   ```

5. **Jalankan Aplikasi:**
   Mulai server pengembangan lokal:
   ```bash
   php spark serve
   ```
   Aplikasi akan dapat diakses melalui browser di alamat: `http://localhost:8080`

## Lisensi
Aplikasi ini bersifat _open-source_ di bawah [MIT License](https://opensource.org/licenses/MIT).
