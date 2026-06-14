# GIS Madrasah (Pemetaan Lokasi MIS)

Aplikasi Web GIS (Geographic Information System) untuk pemetaan lokasi Madrasah / MIS menggunakan **CodeIgniter 4** dan **Leaflet.js**.

## Prasyarat (Requirements)

- PHP >= 8.1
- MySQL / MariaDB
- Ekstensi PHP: `intl`, `mbstring`, `json`, `mysqlnd`, `curl`

## Cara Instalasi

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/username/gis_madrasah.git
   cd gis_madrasah
   ```

2. **Install Dependensi:**
   Jika ada direktori `vendor/`, pastikan Anda menjalankan composer:
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   Gandakan file `.env.example` dan ubah namanya menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur konfigurasi database sesuai dengan pengaturan lokal Anda:
   ```ini
   database.default.hostname = localhost
   database.default.database = nama_database_anda
   database.default.username = user_database_anda
   database.default.password = password_database_anda
   ```

4. **Import Database:**
   Buat database baru di MySQL dan import struktur tabel (jika Anda memiliki file ekspor SQL).

5. **Jalankan Aplikasi:**
   Mulai local development server CodeIgniter:
   ```bash
   php spark serve
   ```
   Akses di browser pada `http://localhost:8080/`

## Fitur

- Peta Interaktif menggunakan Leaflet.js
- Marker, Circle, Polygon, Polyline
- Geolocation pengguna
- Input dan manajemen data lokasi Madrasah
- Export laporan ke PDF dan Excel

## Keamanan

Pastikan Anda tidak memodifikasi `.gitignore` sehingga file `.env` ter-upload. File `.env` sudah di-ignore secara default untuk mencegah kebocoran *credentials*.

---
Dibuat dengan CodeIgniter 4.
