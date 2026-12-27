<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** auth = harus login; auth:admin / auth:customer = harus peran tertentu. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $role  = $arguments[0] ?? null;
        $login = $role === 'admin' ? '/admin/login' : '/login';
        $user  = current_user();

        if ($user === null) {
            return redirect()->to($login)->with('error', 'Silakan masuk terlebih dahulu.');
        }
        if ($role !== null && $user['role'] !== $role) {
            return redirect()->to($role === 'admin' ? $login : '/admin')
                ->with('error', 'Halaman tersebut memerlukan akun ' . ($role === 'admin' ? 'admin.' : 'pelanggan.'));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
