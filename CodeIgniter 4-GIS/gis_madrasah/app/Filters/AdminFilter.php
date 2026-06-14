<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    /**
     * Lakukan pengecekan otorisasi level admin sebelum controller dieksekusi
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // 1. Cek apakah user sudah login, jika belum arahkan ke login
        if (!session()->get('isLogin')) {
            return redirect()->to('/auth/login');
        }

        // 2. Cek apakah role user BUKAN admin
        if (session()->get('role') !== 'admin') {
            // Set pesan error menggunakan flashdata dan arahkan kembali ke root/beranda
            session()->setFlashdata('error', 'Akses ditolak!');
            return redirect()->to('/');
        }
    }

    /**
     * Dieksekusi setelah controller berjalan (dikosongkan)
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}