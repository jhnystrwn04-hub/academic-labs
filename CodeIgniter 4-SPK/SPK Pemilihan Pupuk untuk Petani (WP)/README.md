# SPK Pemilihan Pupuk untuk Petani (WP)

Sistem Pendukung Keputusan (SPK) untuk membantu petani memilih pupuk terbaik berdasarkan kriteria-kriteria tertentu menggunakan metode **Weighted Product (WP)**. Aplikasi ini dibangun dengan framework CodeIgniter 4.

## Persyaratan Server

- PHP 8.2 atau lebih baru
- Ekstensi PHP: `intl`, `mbstring`, `json`, `mysqlnd`
- Web Server (Apache/Nginx)
- Database MySQL/MariaDB

## Cara Instalasi

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/username/spk-pupuk.git
   cd spk-pupuk
   ```

2. **Instal dependensi Composer:**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   Salin file `.env.example` menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur konfigurasi database sesuai dengan pengaturan server lokal Anda:
   ```env
   database.default.hostname = localhost
   database.default.database = nama_database
   database.default.username = root
   database.default.password = password_anda
   ```

4. **Jalankan Migrasi dan Seeder (Opsional jika ada):**
   ```bash
   php spark migrate
   php spark db:seed UserSeeder
   ```

5. **Jalankan Aplikasi:**
   Gunakan server lokal bawaan CodeIgniter:
   ```bash
   php spark serve
   ```
   Aplikasi akan berjalan di `http://localhost:8080/`.

## Fitur Utama

- Autentikasi Pengguna
- Manajemen Data Pupuk (Alternatif)
- Manajemen Data Kriteria & Bobot
- Perhitungan Metode Weighted Product (WP)
- Laporan & Riwayat Perhitungan

## Keamanan
Pastikan `.env` tidak pernah dikomit ke repository publik. Gunakan `.env.example` sebagai referensi. Mode `CI_ENVIRONMENT` telah diatur ke `production` secara default di repository untuk keamanan maksimal saat deploy.
