# SPK Pemilihan Rumah Sakit & Klinik Terdekat (WP)

Sistem Pendukung Keputusan (SPK) untuk pemilihan fasilitas kesehatan rumah sakit dan klinik terdekat dengan menggunakan metode Weighted Product (WP). Dibangun menggunakan framework PHP CodeIgniter 4.

## Persiapan & Instalasi

1. **Clone Repositori**
   Clone repositori ini ke komputer Anda.

2. **Pengaturan Lingkungan (.env)**
   * Salin file `.env.example` dan ubah namanya menjadi `.env`
   * Sesuaikan `app.baseURL` dengan url lokal Anda (misal: `http://localhost/spk-faskes/public` atau `http://localhost:8080/` jika menggunakan `php spark serve`)
   * Konfigurasi koneksi database di bagian `database.default` pada file `.env`

3. **Database**
   * Buat database baru di MySQL (misal: `db_spk_rumahsakit`)
   * Import file `.sql` jika tersedia, atau jalankan migrasi dan seeder:
     ```bash
     php spark migrate
     php spark db:seed UserSeeder
     ```
   * *Catatan:* `UserSeeder` memiliki kredensial default untuk pengujian lokal (`admin@spk.com`, password: `admin123`). Harap ganti jika akan digunakan di *production*.

4. **Jalankan Server Lokal**
   Gunakan development server bawaan CodeIgniter:
   ```bash
   php spark serve
   ```
   Aplikasi dapat diakses melalui `http://localhost:8080`

## Keamanan
Repositori ini dirancang untuk di-deploy di lingkungan *production*. Harap pastikan:
- File `.env` tidak ter-push ke GitHub.
- Folder `writable/` dipastikan dapat ditulis (*writable*) oleh server.
