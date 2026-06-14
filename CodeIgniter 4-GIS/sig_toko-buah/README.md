# GIS Toko Buah (CodeIgniter 4)

Sistem Informasi Geografis (GIS) pemetaan lokasi toko buah berbasis web menggunakan CodeIgniter 4 dan Leaflet.js.

## Fitur Utama
- Pemetaan interaktif menggunakan Leaflet.js
- CRUD Data Lokasi Toko Buah
- Fitur Live Search untuk mencari toko
- Export Laporan (PDF / Excel)
- Fitur dasar GIS: Marker, Circle, Polygon, Polyline, GeoJSON, Geolocation

## Persyaratan Sistem
- PHP 8.1 atau lebih tinggi
- MySQL / MariaDB
- Composer

## Cara Instalasi

1. Clone repositori ini ke komputer Anda:
   ```bash
   git clone https://github.com/username-anda/nama-repo.git
   ```

2. Masuk ke direktori project:
   ```bash
   cd nama-repo
   ```

3. Install semua dependencies menggunakan Composer:
   ```bash
   composer install
   ```

4. Konfigurasi Environment:
   Duplikat file `.env.example` dan ubah namanya menjadi `.env`.
   ```bash
   cp .env.example .env
   ```

5. Buka file `.env` di text editor Anda, lalu atur koneksi database Anda:
   ```env
   database.default.hostname = localhost
   database.default.database = nama_database_anda
   database.default.username = root
   database.default.password = 
   ```

6. Import file database `.sql` (jika ada) ke phpMyAdmin atau DBMS Anda.

7. Jalankan local development server:
   ```bash
   php spark serve
   ```

8. Buka browser dan akses URL berikut:
   [http://localhost:8080/](http://localhost:8080/)

---
*Proyek ini merupakan hasil tugas/ujian akhir semester mata kuliah Sistem Informasi Geografis (GIS).*
