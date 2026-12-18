<?php

namespace App\Controllers;

use App\Models\PembelianModel;
use App\Models\SupplierModel;

class Supplier extends BaseController
{
    private function rules(): array
    {
        return [
            'nama_supplier' => ['label' => 'Nama supplier', 'rules' => 'required|max_length[100]'],
            'telepon'       => ['label' => 'Telepon', 'rules' => 'required|min_length[8]|max_length[20]|regex_match[/^[0-9+\-\s]+$/]'],
            'alamat'        => ['label' => 'Alamat', 'rules' => 'permit_empty|max_length[500]'],
        ];
    }

    private function inputData(): array
    {
        return [
            'nama_supplier' => trim((string) $this->request->getPost('nama_supplier')),
            'telepon'       => trim((string) $this->request->getPost('telepon')),
            'alamat'        => trim((string) $this->request->getPost('alamat')) ?: null,
        ];
    }

    public function index()
    {
        $supplier = (new SupplierModel())->orderBy('nama_supplier', 'ASC')->findAll();

        return view('supplier/index', ['title' => 'Data Supplier', 'supplier' => $supplier]);
    }

    public function create()
    {
        return view('supplier/form', ['title' => 'Tambah Supplier', 'supplier' => null]);
    }

    public function store()
    {
        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        (new SupplierModel())->insert($data);

        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil disimpan.');
    }

    public function edit($id)
    {
        $supplier = (new SupplierModel())->find($id);
        if (! $supplier) {
            return redirect()->to(base_url('supplier'))->with('error', 'Supplier tidak ditemukan.');
        }

        return view('supplier/form', ['title' => 'Ubah Supplier', 'supplier' => $supplier]);
    }

    public function update($id)
    {
        $model = new SupplierModel();
        if (! $model->find($id)) {
            return redirect()->to(base_url('supplier'))->with('error', 'Supplier tidak ditemukan.');
        }

        $data = $this->inputData();
        if (! $this->validateData($data, $this->rules())) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        $model->update($id, $data);

        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil diperbarui.');
    }

    public function delete($id)
    {
        // Supplier yang pernah memasok obat tidak boleh dihapus (riwayat pembelian)
        if ((new PembelianModel())->where('supplier_id', $id)->countAllResults() > 0) {
            return redirect()->to(base_url('supplier'))
                ->with('error', 'Supplier tidak dapat dihapus karena sudah tercatat pada riwayat pembelian.');
        }

        (new SupplierModel())->delete($id);

        return redirect()->to(base_url('supplier'))->with('success', 'Supplier berhasil dihapus.');
    }
}
