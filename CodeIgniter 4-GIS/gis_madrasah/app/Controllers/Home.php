<?php

namespace App\Controllers;

use App\Models\ModelLokasi;

class Home extends BaseController
{
    protected $modelLokasi;

    public function __construct()
    {
        // Inisialisasi ModelLokasi untuk mengambil data peta dari database
        $this->modelLokasi = new ModelLokasi();
    }

    /**
     * Halaman Default / Index
     */
    public function index()
    {
        // Panggil method dashboard agar variabel statistik ikut terkirim ke view
        return $this->dashboard();
    }

    /**
     * Halaman Dashboard
     */
    public function dashboard()
    {
        // Ambil semua data lokasi
        $lokasi = $this->modelLokasi->getAllData();
        
        $totalLokasi = count($lokasi);
        $totalKisaran = 0;
        $totalTanjungbalai = 0;

        // Filter sederhana berdasarkan latitude
        foreach ($lokasi as $l) {
            // Kisaran berada di koordinat latitude sekitar 2.97 - 2.99
            if ($l['latitude'] >= 2.97 && $l['latitude'] <= 2.99) {
                $totalKisaran++;
            } 
            // Tanjungbalai berada di koordinat latitude sekitar 2.95 - 2.97 (di bawah 2.97)
            elseif ($l['latitude'] >= 2.95 && $l['latitude'] < 2.97) {
                $totalTanjungbalai++;
            }
        }

        $data = [
            'judul'             => 'Dashboard',
            'page'              => 'v_dashboard',
            'totalLokasi'       => $totalLokasi,
            'totalKisaran'      => $totalKisaran,
            'totalTanjungbalai' => $totalTanjungbalai
        ];
        
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Menampilkan Peta Dasar
     */
    public function viewMap()
    {
        $data = [
            'judul' => 'View Map',
            'page'  => 'v_view_map'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Pilihan Base Map Leaflet
     */
    public function baseMap()
    {
        $data = [
            'judul' => 'Base Map',
            'page'  => 'v_base_map'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Menampilkan Marker
     */
    public function marker()
    {
        $data = [
            'judul' => 'Marker',
            'page'  => 'v_marker'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Menampilkan Circle
     */
    public function circle()
    {
        $data = [
            'judul' => 'Circle',
            'page'  => 'v_circle'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Menampilkan Polyline
     */
    public function polyline()
    {
        $data = [
            'judul' => 'Polyline',
            'page'  => 'v_polyline'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Menampilkan Polygon
     */
    public function polygon()
    {
        $data = [
            'judul' => 'Polygon',
            'page'  => 'v_polygon'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Menampilkan GeoJSON
     */
    public function geojson()
    {
        $data = [
            'judul' => 'GeoJSON',
            'page'  => 'v_geojson'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Mendapatkan Titik Koordinat (Get Coordinate)
     */
    public function getcoordinate()
    {
        $data = [
            'judul' => 'Get Coordinate',
            'page'  => 'v_get_coordinate'
        ];
        return view('v_template', $data);
    }

    /**
     * Fitur Pembelajaran: Deteksi Lokasi Pengguna (Geolocation)
     */
    public function geolocation()
    {
        $data = [
            'judul' => 'Geolocation',
            'page'  => 'v_geo_location'
        ];
        return view('v_template', $data);
    }

    /**
     * Halaman Peta Dinamis dari Database (Pemetaan)
     */
    public function pemetaan()
    {
        // Memanggil semua data lokasi menggunakan method dari ModelLokasi
        $lokasi = $this->modelLokasi->getAllData();

        $data = [
            'judul'  => 'Pemetaan Sekolah MIS/madrasah',
            'page'   => 'v_pemetaan',
            'lokasi' => $lokasi // Passing data lokasi ke view
        ];
        
        return view('v_template', $data);
    }
}