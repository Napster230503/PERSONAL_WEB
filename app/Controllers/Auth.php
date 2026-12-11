<?php

namespace App\Controllers;

use Config\Database;

class Auth extends BaseController
{
    public function index()
    {
        return view('auth/login');
    }

    public function login_process()
    {
        $throttler = service('throttler');
        $key = 'login-' . hash('sha256', $this->request->getIPAddress());
        if (! $throttler->check($key, 5, 300)) {
            return $this->response->setStatusCode(429)
                ->setHeader('Retry-After', (string) $throttler->getTokenTime())
                ->setBody('Terlalu banyak percobaan masuk. Silakan coba lagi nanti.');
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $failure = 'Username atau kata sandi salah.';
        if (! is_string($username) || $username === '' || mb_strlen($username) > 100
            || ! is_string($password) || $password === '' || strlen($password) > 4096) {
            return redirect()->to(base_url('login'))->with('error', $failure);
        }

        $user = Database::connect()->table('users')->where('username', $username)->get()->getRow();
        if ($user === null || ! password_verify($password, $user->password)) {
            return redirect()->to(base_url('login'))->with('error', $failure);
        }

        $session = session();
        $destination = $session->get('adminReturnTo') ?? base_url('admin/experience');
        $session->remove('adminReturnTo');
        $session->regenerate(true);
        $session->set([
            'username'   => $user->username,
            'isLoggedIn' => true,
        ]);

        return redirect()->to($destination);
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(base_url('login'));
    }
}
