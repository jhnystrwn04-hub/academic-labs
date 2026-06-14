# SPK Pemilihan Merek Beras Terbaik (SAW)

Sistem Pendukung Keputusan (SPK) untuk menentukan merek beras terbaik menggunakan metode **Simple Additive Weighting (SAW)**. Aplikasi ini dibangun dengan framework **CodeIgniter 4**.

## Persyaratan Server

* PHP 8.2 atau lebih baru
* MySQL / MariaDB
* Ekstensi PHP: `intl`, `mbstring`, `json`, `mysqlnd`

## Cara Instalasi

1. **Clone repositori ini:**
   ```bash
   git clone https://github.com/username/repo-name.git
   cd repo-name
   ```

2. **Install Dependencies (jika menggunakan composer):**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment:**
   Salin file `.env.example` menjadi `.env`.
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` dan atur kredensial database Anda:
   ```ini
   CI_ENVIRONMENT = development # ubah ke production jika sudah live
   app.baseURL = 'http://localhost:8080/'
   
   database.default.hostname = localhost
   database.default.database = nama_database_anda
   database.default.username = root
   database.default.password = password_anda
   ```

4. **Jalankan Aplikasi Lokal:**
   ```bash
   php spark serve
   ```
   Aplikasi dapat diakses di `http://localhost:8080`
