<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ObatModel;

class Kategori extends BaseController
{
    /** Aturan validasi dipakai bersama oleh store() dan update(). */
    private function rules(int $id = 0): array
    {
        return [
            'nama_kategori' => ['label' => 'Nama kategori', 'rules' => "required|max_length[60]|is_unique[kategori.nama_kategori,id,{$id}]"],
            'keterangan'    => ['label' => 'Keterangan', 'rules' => 'permit_empty|max_length[255]'],
        ];
    }

    private function inputData(): array
    {
        return [
            'nama_kategori' => trim((string) $this->request->getPost('nama_kategori')),
            'keterangan'    => trim((string) $this->request->getPost('keterangan')) ?: null,
        ];
    }

    public function index()
    {
        $kategori = db_connect()->table('kategori')
            ->select('kategori.*, COUNT(obat.id) AS jumlah_obat')
            ->join('obat', 'obat.kategori_id = kategori.id', 'left')
            ->groupBy('kategori.id')
            ->orderBy('kategori.nama_kategori', 'ASC')
            ->get()->getResultArray();

        return view('kategori/index', ['title' => 'Kategori Obat', 'kategori' => $kategori]);
    }

    public function create()
    {
        return view('kategori/form', ['title' => 'Tambah Kategori', 'kategori' => null]);
    }

    public function store()
    {
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        (new KategoriModel())->insert($data);

        return redirect()->to(base_url('kategori'))->with('success', 'Kategori berhasil disimpan.');
    }

    public function edit($id)
    {
        $kategori = (new KategoriModel())->find($id);
        if (! $kategori) {
            return redirect()->to(base_url('kategori'))->with('error', 'Kategori tidak ditemukan.');
        }

        return view('kategori/form', ['title' => 'Ubah Kategori', 'kategori' => $kategori]);
    }

    public function update($id)
    {
        $model = new KategoriModel();
        if (! $model->find($id)) {
            return redirect()->to(base_url('kategori'))->with('error', 'Kategori tidak ditemukan.');
        }

        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules((int) $id))) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $model->update($id, $data);

        return redirect()->to(base_url('kategori'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Kategori yang masih dipakai obat tidak boleh dihapus
        if ((new ObatModel())->where('kategori_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('kategori'))
                ->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh data obat.');
        }

        (new KategoriModel())->delete($id);

        return redirect()->to(base_url('kategori'))->with('success', 'Kategori berhasil dihapus.');
    }
}
