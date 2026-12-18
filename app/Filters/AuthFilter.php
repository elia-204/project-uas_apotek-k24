<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Filter autentikasi dan otorisasi.
 *
 *  - auth              : harus sudah login.
 *  - auth:admin|kasir  : harus login dan role termasuk daftar yang diizinkan.
 */
class AuthFilter implements FilterInterface
{
    /** Halaman awal tiap role (tujuan pengalihan saat akses ditolak). */
    private const HALAMAN_AWAL = [
        'admin'    => 'dashboard',
        'apoteker' => 'dashboard',
        'kasir'    => 'penjualan',
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('logged_in')) {
            return redirect()->to(base_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        $diizinkan = $this->daftarRole($arguments);
        $role      = (string) session()->get('role');

        if ($diizinkan !== [] && ! in_array($role, $diizinkan, true)) {
            $tujuan = self::HALAMAN_AWAL[$role] ?? 'dashboard';

            return redirect()->to(base_url($tujuan))
                ->with('error', 'Akses ditolak. Role akun Anda tidak memiliki izin membuka halaman ini.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }

    /** Mengubah argumen filter "admin|kasir" menjadi array ['admin', 'kasir']. */
    private function daftarRole($arguments): array
    {
        $hasil = [];
        foreach ((array) $arguments as $argumen) {
            foreach (explode('|', (string) $argumen) as $role) {
                $role = trim($role);
                if ($role !== '') {
                    $hasil[] = $role;
                }
            }
        }

        return $hasil;
    }
}
