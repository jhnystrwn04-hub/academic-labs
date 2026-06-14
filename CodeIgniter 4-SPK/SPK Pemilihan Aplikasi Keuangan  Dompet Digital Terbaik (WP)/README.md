# SPK Pemilihan Aplikasi Keuangan & Dompet Digital Terbaik

Sistem Pendukung Keputusan (SPK) untuk menentukan aplikasi e-wallet terbaik menggunakan **Metode Weighted Product (WP)**. Dibangun menggunakan CodeIgniter 4.

## Persyaratan
- PHP >= 8.2
- MySQL / MariaDB
- Composer

## Cara Instalasi

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/username-anda/repo-anda.git
   cd repo-anda
   ```

2. **Instal dependensi menggunakan Composer:**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   Duplikat file `.env.example` dan ubah namanya menjadi `.env`:
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` lalu sesuaikan konfigurasi koneksi database Anda:
   ```env
   database.default.hostname = localhost
   database.default.database = nama_database_anda
   database.default.username = user_database
   database.default.password = password_database
   ```

4. **Migrasi dan Seeding Database:**
   Jalankan perintah berikut untuk membuat struktur tabel dan mengisi data awal:
   ```bash
   php spark migrate
   php spark db:seed UserSeeder
   ```
   *Catatan: Segera ubah password akun default setelah login pertama kali.*

5. **Jalankan Aplikasi:**
   ```bash
   php spark serve
   ```
   Aplikasi dapat diakses melalui browser di alamat `http://localhost:8080`
