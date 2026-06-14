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
        // Arahkan ke dashboard menggunakan base_url agar terkena AuthFilter
        return redirect()->to(base_url('dashboard'));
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
            'totalTanjungbalai' => $totalTanjungbalai,
            'lokasi'            => $lokasi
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
            'judul'  => 'Pemetaan Toko Sepeda',
            'page'   => 'v_pemetaan',
            'lokasi' => $lokasi // Passing data lokasi ke view
        ];
        
        return view('v_template', $data);
    }
}