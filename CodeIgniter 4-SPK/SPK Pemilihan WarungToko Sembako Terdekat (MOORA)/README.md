# SPK Pemilihan Toko Sembako Terdekat (MOORA)

Sistem Pendukung Keputusan (SPK) berbasis web untuk menentukan toko atau warung sembako terdekat dan terbaik menggunakan metode **MOORA (Multi-Objective Optimization on the basis of Ratio Analysis)**. Dibangun menggunakan framework CodeIgniter 4.

## Fitur
- Manajemen Kriteria & Subkriteria (Benefit / Cost)
- Manajemen Data Alternatif (Toko Sembako)
- Perhitungan Matriks dan Optimasi MOORA secara otomatis
- Export Laporan Hasil Perangkingan (PDF & Excel)
- Dashboard Statistik

## Persyaratan Sistem
- PHP 8.1 atau lebih baru
- Ekstensi PHP: `intl`, `mbstring`, `json`, `mysqlnd`
- MySQL / MariaDB
- Composer (untuk menginstal dependensi)

## Cara Instalasi

1. **Clone repositori ini** (atau ekstrak file zip ke htdocs/www).
   ```bash
   git clone https://github.com/username/repo-name.git
   cd repo-name
   ```

2. **Instal dependensi Composer**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment**
   - Copy file `.env.example` dan ubah namanya menjadi `.env`
   ```bash
   cp .env.example .env
   ```
   - Buka file `.env` dan atur URL dasar serta koneksi database Anda:
   ```env
   CI_ENVIRONMENT = development # Ubah ke production saat rilis
   app.baseURL = 'http://localhost:8080/'
   
   database.default.hostname = localhost
   database.default.database = nama_database_anda
   database.default.username = root
   database.default.password = password_anda
   ```

4. **Migrasi Database & Seeder (Opsional jika ada file migrasi)**
   ```bash
   php spark migrate
   php spark db:seed DatabaseSeeder
   ```
   *(Catatan: Jika Anda disediakan file `.sql` terpisah untuk import data awal, silakan import via phpMyAdmin).*

5. **Jalankan Aplikasi**
   ```bash
   php spark serve
   ```
   Aplikasi dapat diakses di `http://localhost:8080/`.

## Lisensi

Proyek ini menggunakan lisensi MIT.
