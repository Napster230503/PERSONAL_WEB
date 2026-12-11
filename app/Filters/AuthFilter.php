<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Logika yang dijalankan SEBELUM akses ke controller
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if ($session->get('isLoggedIn') !== true) {
            $uri = $request->getUri();
            $path = ltrim($uri->getRoutePath(), '/');
            if (strtoupper($request->getMethod()) === 'GET' && str_starts_with($path, 'admin/')) {
                $query = $uri->getQuery();
                $session->set('adminReturnTo', base_url($path) . ($query === '' ? '' : '?' . $query));
            }

            return redirect()->to(base_url('login'))->with('error', 'Akses ditolak. Silakan login dulu!');
        }
    }

    /**
     * Logika yang dijalankan SESUDAH akses ke controller
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Biarkan kosong saja
    }
}
