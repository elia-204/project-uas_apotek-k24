<?php

namespace App\Controllers;

use App\Models\KategoriModel;
use App\Models\ObatModel;

class Obat extends BaseController
{
    private function rules(int $id = 0, bool $baru = true): array
    {
        $rules = [
            'kode_obat'          => ['label' => 'Kode obat', 'rules' => "required|max_length[30]|is_unique[obat.kode_obat,id,{$id}]"],
            'nama_obat'          => ['label' => 'Nama obat', 'rules' => 'required|max_length[120]'],
            'kategori_id'        => ['label' => 'Kategori', 'rules' => 'required|is_not_unique[kategori.id]'],
            'satuan'             => ['label' => 'Satuan', 'rules' => 'required|max_length[20]'],
            'golongan'           => ['label' => 'Golongan', 'rules' => 'required|in_list[bebas,bebas_terbatas,keras]'],
            'harga_beli'         => ['label' => 'Harga beli', 'rules' => 'required|numeric|greater_than_equal_to[0]'],
            'harga_jual'         => ['label' => 'Harga jual', 'rules' => 'required|numeric|greater_than_equal_to[0]'],
            'stok_minimum'       => ['label' => 'Stok minimum', 'rules' => 'required|is_natural|less_than_equal_to[100000]'],
            'tanggal_kadaluarsa' => ['label' => 'Tanggal kedaluwarsa', 'rules' => 'required|valid_date[Y-m-d]'],
        ];
        // Stok awal hanya diisi saat obat baru dibuat; selanjutnya stok berubah lewat pembelian/penjualan
        if ($baru) {
            $rules['stok'] = ['label' => 'Stok awal', 'rules' => 'required|is_natural|less_than_equal_to[1000000]'];
        }

        return $rules;
    }

    private function inputData(bool $baru): array
    {
        $data = [
            'kode_obat'          => strtoupper(trim((string) $this->request->getPost('kode_obat'))),
            'nama_obat'          => trim((string) $this->request->getPost('nama_obat')),
            'kategori_id'        => (int) $this->request->getPost('kategori_id'),
            'satuan'             => trim((string) $this->request->getPost('satuan')),
            'golongan'           => (string) $this->request->getPost('golongan'),
            'harga_beli'         => $this->request->getPost('harga_beli'),
            'harga_jual'         => $this->request->getPost('harga_jual'),
            'stok_minimum'       => $this->request->getPost('stok_minimum'),
            'tanggal_kadaluarsa' => (string) $this->request->getPost('tanggal_kadaluarsa'),
        ];
        if ($baru) {
            $data['stok'] = $this->request->getPost('stok');
        }

        return $data;
    }

    /** Pemeriksaan tambahan di luar aturan validasi bawaan. */
    private function cekAturanBisnis(array $data, bool $baru): ?string
    {
        if ((float) $data['harga_jual'] < (float) $data['harga_beli']) {
            return 'Harga jual tidak boleh lebih rendah dari harga beli.';
        }
        if ($baru && $data['tanggal_kadaluarsa'] < date('Y-m-d')) {
            return 'Tanggal kedaluwarsa obat baru tidak boleh sebelum hari ini.';
        }

        return null;
    }

    public function index()
    {
        $kata = trim((string) $this->request->getGet('q'));

        return view('obat/index', [
            'title' => 'Data Obat',
            'obat'  => (new ObatModel())->getWithKategori($kata),
            'kata'  => $kata,
        ]);
    }

    public function create()
    {
        return view('obat/form', [
            'title'    => 'Tambah Obat',
            'obat'     => null,
            'kategori' => (new KategoriModel())->orderBy('nama_kategori')->findAll(),
        ]);
    }

    public function store()
    {
        $data = $this->inputData(true);
        if (! $this->validateData($data, $this->rules(0, true))) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        if ($galat = $this->cekAturanBisnis($data, true)) {
            return $this->backWithErrors($galat);
        }

        (new ObatModel())->insert($data);

        return redirect()->to(base_url('obat'))->with('success', 'Data obat berhasil disimpan.');
    }

    public function edit($id)
    {
        $obat = (new ObatModel())->find($id);
        if (! $obat) {
            return redirect()->to(base_url('obat'))->with('error', 'Data obat tidak ditemukan.');
        }

        return view('obat/form', [
            'title'    => 'Ubah Obat',
            'obat'     => $obat,
            'kategori' => (new KategoriModel())->orderBy('nama_kategori')->findAll(),
        ]);
    }

    public function update($id)
    {
        $model = new ObatModel();
        if (! $model->find($id)) {
            return redirect()->to(base_url('obat'))->with('error', 'Data obat tidak ditemukan.');
        }

        $data = $this->inputData(false);
        if (! $this->validateData($data, $this->rules((int) $id, false))) {
            return $this->backWithErrors($this->validator->getErrors());
        }
        if ($galat = $this->cekAturanBisnis($data, false)) {
            return $this->backWithErrors($galat);
        }

        $model->update($id, $data);

        return redirect()->to(base_url('obat'))->with('success', 'Data obat berhasil diperbarui.');
    }

    public function delete($id)
    {
        $db = db_connect();
        $dipakai = $db->table('detail_penjualan')->where('obat_id', $id)->countAllResults()
            + $db->table('detail_pembelian')->where('obat_id', $id)->countAllResults();

        // Obat yang sudah punya riwayat transaksi tidak boleh dihapus
        if ($dipakai > 0) {
            return redirect()->to(base_url('obat'))
                ->with('error', 'Obat tidak dapat dihapus karena sudah tercatat pada riwayat pembelian atau penjualan.');
        }

        (new ObatModel())->delete($id);

        return redirect()->to(base_url('obat'))->with('success', 'Data obat berhasil dihapus.');
    }
}
