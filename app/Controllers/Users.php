<?php

namespace App\Controllers;

use App\Models\UserModel;

class Users extends BaseController
{
    private function rules(int $id = 0, bool $passwordWajib = true): array
    {
        return [
            'username' => ['label' => 'Username', 'rules' => "required|min_length[3]|max_length[50]|is_unique[users.username,id,{$id}]"],
            'email'    => ['label' => 'Email', 'rules' => "required|valid_email|max_length[100]|is_unique[users.email,id,{$id}]"],
            'password' => ['label' => 'Password', 'rules' => ($passwordWajib ? 'required' : 'permit_empty') . '|min_length[6]|max_length[72]'],
            'role'     => ['label' => 'Role', 'rules' => 'required|in_list[admin,apoteker,kasir]'],
        ];
    }

    private function inputData(): array
    {
        return [
            'username' => trim((string) $this->request->getPost('username')),
            'email'    => trim((string) $this->request->getPost('email')),
            'password' => (string) $this->request->getPost('password'),
            'role'     => (string) $this->request->getPost('role'),
        ];
    }

    public function index()
    {
        return view('users/index', [
            'title' => 'Pengaturan Pengguna',
            'users' => (new UserModel())->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('users/form', ['title' => 'Tambah Pengguna', 'user' => null]);
    }

    public function store()
    {
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        // Kata sandi disimpan sebagai hash, bukan teks biasa
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        (new UserModel())->insert($data);

        return redirect()->to(base_url('users'))->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $user = (new UserModel())->find($id);
        if (! $user) {
            return redirect()->to(base_url('users'))->with('error', 'Pengguna tidak ditemukan.');
        }

        return view('users/form', ['title' => 'Ubah Pengguna', 'user' => $user]);
    }

    public function update($id)
    {
        $model = new UserModel();
        if (! $model->find($id)) {
            return redirect()->to(base_url('users'))->with('error', 'Pengguna tidak ditemukan.');
        }

        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules((int) $id, false))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        // Password kosong berarti tidak diganti
        if ($data['password'] === '') {
            unset($data['password']);
        } else {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }
        $model->update($id, $data);

        return redirect()->to(base_url('users'))->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((int) $id === (int) session()->get('user_id')) {
            return redirect()->to(base_url('users'))->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        $db = db_connect();
        $punyaTransaksi = $db->table('penjualan')->where('user_id', $id)->countAllResults()
            + $db->table('pembelian')->where('user_id', $id)->countAllResults();
        if ($punyaTransaksi > 0) {
            return redirect()->to(base_url('users'))
                ->with('error', 'Pengguna tidak dapat dihapus karena sudah mencatat transaksi.');
        }

        (new UserModel())->delete($id);

        return redirect()->to(base_url('users'))->with('success', 'Pengguna berhasil dihapus.');
    }
}
