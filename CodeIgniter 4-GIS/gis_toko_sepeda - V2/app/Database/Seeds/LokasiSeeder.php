<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LokasiSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // --- DATA KISARAN (lat 2.97–2.99, lng 99.60–99.65) ---
            [
                'nama_lokasi'   => 'Toko Sinar Maju',
                'alamat_lokasi' => 'XJMH+4V5, Jl. Diponegoro, Kisaran Kota, Kec. Kota Kisaran Barat, Kabupaten Asahan, Sumatera Utara 21215',
                'latitude'      => 2.98123456,
                'longitude'     => 99.62345678,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Menjual berbagai macam sepeda anak, MTB dewasa, dan perlengkapannya.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Polygon Cycle Kisaran',
                'alamat_lokasi' => 'Jl. Imam Bonjol No. 12, Kisaran Timur, Kabupaten Asahan',
                'latitude'      => 2.97543210,
                'longitude'     => 99.61543210,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Dealer resmi sepeda merk Polygon. Melayani servis dan penjualan sparepart.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Sentral Sepeda Asahan',
                'alamat_lokasi' => 'Jl. Cokroaminoto No. 45, Kisaran Barat, Kabupaten Asahan',
                'latitude'      => 2.98876543,
                'longitude'     => 99.63876543,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Pusat grosir dan eceran sepeda gunung (MTB) dan BMX.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Jaya Bike Shop Kisaran',
                'alamat_lokasi' => 'Jl. Sisingamangaraja No. 88, Kisaran, Kabupaten Asahan',
                'latitude'      => 2.97211111,
                'longitude'     => 99.64122222,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Toko sepeda terlengkap dengan layanan garansi resmi dan cuci sepeda.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Kisaran MTB Center',
                'alamat_lokasi' => 'Jl. Budi Utomo No. 9, Mutiara, Kisaran Timur',
                'latitude'      => 2.98566666,
                'longitude'     => 99.61088888,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Spesialis rakit sepeda kustom dan aksesoris touring lengkap.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'United Bike Mutiara',
                'alamat_lokasi' => 'Jl. Lintas Sumatera No. 22, Sentang, Kisaran',
                'latitude'      => 2.97933333,
                'longitude'     => 99.62899999,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Dealer United Bike. Tersedia sepeda lipat (folding bike) dan road bike.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],

            // --- DATA TANJUNGBALAI (lat 2.95–2.97, lng 99.78–99.82) ---
            [
                'nama_lokasi'   => 'PLANET bike',
                'alamat_lokasi' => 'Jl. H.O.S. Cokroaminoto No.33, Pantai Burung, Tanjungbalai Selatan, Kota Tanjung Balai, Sumatera Utara',
                'latitude'      => 2.96123456,
                'longitude'     => 99.80123456,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Menjual sepeda balap, MTB, aksesoris gowes, dan melayani servis.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Tanjungbalai Cycle Store',
                'alamat_lokasi' => 'Jl. Sudirman No. 10, Karya, Tanjungbalai Selatan',
                'latitude'      => 2.95567890,
                'longitude'     => 99.79567890,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Toko sepeda listrik (e-bike) dan sepeda konvensional kualitas terbaik.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Bintang Sepeda Tanjungbalai',
                'alamat_lokasi' => 'Jl. Veteran No. 5, Indra Sakti, Tanjungbalai Selatan',
                'latitude'      => 2.96811111,
                'longitude'     => 99.81511111,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Menyediakan helm sepeda, ban luar/dalam, dan sparepart grupset Shimano.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Harmoni Bike Shop',
                'alamat_lokasi' => 'Jl. S. Parman No. 21, Tanjungbalai Utara',
                'latitude'      => 2.95233333,
                'longitude'     => 99.81133333,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Tempat andalan modifikasi sepeda, cat ulang rangka, dan setting rem.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Pacific Bike Center',
                'alamat_lokasi' => 'Jl. Asahan No. 14, Tanjungbalai Selatan',
                'latitude'      => 2.96544444,
                'longitude'     => 99.78544444,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Pusat sepeda merk Pacific untuk segala usia. Tersedia layanan antar.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'nama_lokasi'   => 'Karya Maju Sepeda',
                'alamat_lokasi' => 'Jl. MT Haryono No. 77, Selat Tanjung Medan, Datuk Bandar Timur',
                'latitude'      => 2.95955555,
                'longitude'     => 99.79855555,
                'foto_lokasi'   => 'default.jpg',
                'deskripsi'     => 'Jual beli sepeda bekas berkualitas dan sepeda baru dengan harga terjangkau.',
                'created_at'    => date('Y-m-d H:i:s'),
                'updated_at'    => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('tbl_lokasi')->insertBatch($data);
    }
}