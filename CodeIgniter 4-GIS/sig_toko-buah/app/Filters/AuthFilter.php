<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Lakukan pengecekan sebelum controller dieksekusi
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        // Jika tidak ada session 'isLogin' (belum login), arahkan ke halaman login
        if (!session()->get('isLogin')) {
            return redirect()->to(base_url('auth/login'));
        }
    }

    /**
     * Dieksekusi setelah controller berjalan (dikosongkan karena tidak diperlukan)
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing
    }
}