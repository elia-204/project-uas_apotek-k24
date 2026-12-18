<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(base_url('dashboard'));
        }

        return view('auth/login');
    }

    public function process()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return redirect()->to(base_url('login'))->with('error', 'Username dan password wajib diisi.');
        }

        $user = (new UserModel())->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->to(base_url('login'))->with('error', 'Username atau password salah!');
        }

        // Ganti ID session setelah login (mencegah session fixation)
        session()->regenerate();
        session()->set([
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'role'      => $user['role'],
            'logged_in' => true,
        ]);

        if ($user['role'] === 'kasir') {
            return redirect()->to(base_url('penjualan'))->with('success', 'Selamat bertugas, ' . $user['username'] . '!');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Selamat datang, ' . $user['username'] . '!');
    }

    public function logout()
    {
        // Hapus data login lalu buat ID session baru; session tidak di-destroy
        // supaya pesan flash di bawah tetap tersimpan dan tampil di halaman login.
        session()->remove(['user_id', 'username', 'role', 'logged_in']);
        session()->regenerate(true);

        return redirect()->to(base_url('login'))->with('success', 'Berhasil logout.');
    }
}
