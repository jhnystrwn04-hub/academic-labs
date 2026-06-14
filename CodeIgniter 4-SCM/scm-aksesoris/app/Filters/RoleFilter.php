<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Pastikan user sudah login sebelum ngecek role
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/auth/login');
        }

        $role = session()->get('role');

        // Jika argument role didefinisikan di route, dan role user tidak ada di array tersebut
        if ($arguments && !in_array($role, $arguments)) {
            // Bisa lempar ke halaman 403 atau kembali ke dashboard
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak perlu diisi
    }
}