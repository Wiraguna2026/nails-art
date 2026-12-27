<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function home()
    {
        $user = current_user();

        return redirect()->to($user === null ? '/login' : ($user['role'] === 'admin' ? '/admin' : '/dashboard'));
    }

    public function login()
    {
        return view('auth/login', ['admin' => false]);
    }

    public function adminLogin()
    {
        return view('auth/login', ['admin' => true]);
    }

    public function attempt()
    {
        return $this->signIn('customer', '/login', '/dashboard');
    }

    public function adminAttempt()
    {
        return $this->signIn('admin', '/admin/login', '/admin');
    }

    private function signIn(string $role, string $back, string $next)
    {
        // Batasi percobaan login: 10 kali per menit per alamat IP.
        if (! service('throttler')->check('login-' . md5($this->request->getIPAddress()), 10, MINUTE)) {
            return redirect()->to($back)->with('error', 'Terlalu banyak percobaan. Coba lagi sebentar lagi.');
        }
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $user  = model('UserModel')->where('email', $email)->where('role', $role)->first();

        if ($user === null || ! password_verify((string) $this->request->getPost('password'), $user['password_hash'])) {
            return redirect()->to($back)->withInput()->with('error', 'Email atau kata sandi salah.');
        }
        session()->regenerate(true);
        session()->set('user_id', $user['id']);

        return redirect()->to($next);
    }

    public function register()
    {
        return view('auth/register');
    }

    public function store()
    {
        $rules = [
            'name'     => ['label' => 'Nama lengkap', 'rules' => 'required|max_length[100]'],
            'email'    => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]'],
            'phone'    => ['label' => 'Nomor HP', 'rules' => 'required|regex_match[/^[0-9+ \-]{9,20}$/]'],
            'password' => ['label' => 'Kata sandi', 'rules' => 'required|min_length[8]|max_length[72]'],
        ];
        if (! $this->validate($rules)) {
            return redirect()->to('/daftar')->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->validator->getValidated();
        $id   = model('UserModel')->insert([
            'name'          => trim($data['name']),
            'email'         => strtolower($data['email']),
            'phone'         => $data['phone'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'          => 'customer',
        ]);
        session()->regenerate(true);
        session()->set('user_id', $id);

        return redirect()->to('/dashboard')->with('success', 'Akun berhasil dibuat.');
    }

    public function logout()
    {
        session()->remove('user_id');
        session()->regenerate(true);

        return redirect()->to('/login');
    }
}
