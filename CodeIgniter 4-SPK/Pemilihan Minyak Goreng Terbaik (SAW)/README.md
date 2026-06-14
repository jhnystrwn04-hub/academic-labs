# Pemilihan Minyak Goreng Terbaik (SAW)

Sistem Pendukung Keputusan (SPK) untuk menentukan minyak goreng terbaik menggunakan metode **Simple Additive Weighting (SAW)**. Dibangun menggunakan framework CodeIgniter 4.

## Fitur Utama
- **Manajemen Kriteria & Alternatif:** Kelola kriteria penilaian dan data minyak goreng.
- **Konversi Nilai & Fuzzifikasi:** Penilaian dan pembobotan kriteria secara terstruktur.
- **Perhitungan SAW Otomatis:** Sistem akan menghitung matriks ternormalisasi dan nilai preferensi (ranking).
- **Riwayat & Laporan:** Simpan riwayat perhitungan dan cetak hasil rekomendasi (PDF/Excel).
- **Multi-role User:** Hak akses berjenjang untuk Admin, Operator, dan User biasa.

## Persyaratan Server
- PHP 8.1 atau lebih baru
- MySQL / MariaDB
- Ekstensi PHP yang dibutuhkan: `intl`, `mbstring`, `json`, `mysqlnd`

## Cara Instalasi (Setup)

1. **Clone repositori ini:**
   ```bash
   git clone <url-repo-anda>
   cd pemilihan-minyak-goreng-saw
   ```

2. **Install dependency (jika Anda memiliki vendor lokal / composer):**
   ```bash
   composer install
   ```

3. **Pengaturan Environment:**
   Salin file konfigurasi *environment* untuk mengatur kredensial database Anda.
   ```bash
   cp .env.example .env
   ```
   Buka file `.env` yang baru dibuat, ubah mode environment dan atur database Anda:
   ```ini
   CI_ENVIRONMENT = development

   database.default.hostname = localhost
   database.default.database = db_spk_minyakgoreng
   database.default.username = root
   database.default.password = 
   ```

4. **Migrasi Database & Seeder:**
   Jalankan migrasi untuk membuat struktur tabel dan seeder untuk data awal pengguna.
   ```bash
   php spark migrate
   php spark db:seed UserSeeder
   ```

5. **Jalankan Aplikasi:**
   ```bash
   php spark serve
   ```
   Aplikasi dapat diakses melalui browser di `http://localhost:8080/`.

## Login Default
Secara default, seeder akan membuat beberapa akun untuk percobaan:
- **Admin:** `admin@spk.com`
- **Operator:** `operator@spk.com`
- **User:** `user@spk.com`

> **Penting:** Anda dapat mengatur password default pada saat seeding dengan mengatur _environment variables_ di sistem atau file `.env` Anda (misal: `DEFAULT_ADMIN_PASS="password_kuat_anda"`). Jika tidak diatur, default password-nya adalah *role* ditambahkan "123" (contoh: `admin123`). Sangat disarankan untuk segera mengganti password bawaan ketika Anda *deploy* ke production.

## Lisensi
Proyek ini dibuat untuk keperluan akademis / UAS. Silakan disesuaikan dengan kebutuhan Anda.
