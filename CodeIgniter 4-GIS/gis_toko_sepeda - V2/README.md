# GIS Toko Sepeda

Sistem Informasi Geografis (SIG) untuk pemetaan toko sepeda di wilayah Kisaran dan Tanjungbalai. Dibangun menggunakan CodeIgniter 4, Leaflet.js, dan Bootstrap.

## Fitur Utama
- Peta sebaran toko sepeda interaktif.
- Pencarian dan filter toko sepeda.
- Manajemen data toko sepeda (Admin).
- Geolokasi pengguna.

## Instalasi

1. Clone repositori ini ke dalam web server lokal Anda (misal: `htdocs` untuk XAMPP).
   ```bash
   git clone https://github.com/username/gis-toko-sepeda.git
   ```

2. Jalankan composer install untuk mengunduh dependensi (vendor).
   ```bash
   composer install
   ```

3. Setup Environment:
   - Copy file `.env.example` dan ubah namanya menjadi `.env`.
   - Buka file `.env` dan atur konfigurasi database Anda. Pastikan mengatur username dan password database lokal Anda.
   ```env
   database.default.hostname = localhost
   database.default.database = db_gis_toko
   database.default.username = root
   database.default.password =
   ```

4. Jalankan Migrasi dan Seeder untuk membuat tabel dan data dummy awal:
   ```bash
   php spark migrate
   php spark db:seed UserSeeder
   php spark db:seed LokasiSeeder
   ```

5. Jalankan aplikasi:
   ```bash
   php spark serve
   ```
   Aplikasi dapat diakses di `http://localhost:8080`.

## Akun Default (Admin)
- Email: `admin@gmail.com`
- Password: `admin` (Harap segera ubah setelah login jika di-deploy ke server publik).

## Kontribusi
Silakan buat *pull request* atau laporkan masalah (*issue*) jika Anda menemukan bug.

## Lisensi
Hak Cipta Dilindungi © 2026.
