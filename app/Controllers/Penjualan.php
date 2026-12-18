<?php

namespace App\Controllers;

use App\Models\DetailPenjualanModel;
use App\Models\ObatModel;
use App\Models\PenjualanModel;

class Penjualan extends BaseController
{
    public function index()
    {
        return view('penjualan/index', [
            'title'     => 'Riwayat Penjualan',
            'penjualan' => (new PenjualanModel())->getDaftar(),
        ]);
    }

    public function create()
    {
        return view('penjualan/create', [
            'title' => 'Transaksi Penjualan (Kasir)',
            'obat'  => (new ObatModel())->getTersedia(),
        ]);
    }

    public function store()
    {
        $data = [
            'nama_pelanggan' => trim((string) $this->request->getPost('nama_pelanggan')),
            'no_resep'       => trim((string) $this->request->getPost('no_resep')),
            'metode'         => (string) $this->request->getPost('metode'),
            'jumlah_bayar'   => $this->request->getPost('jumlah_bayar'),
        ];
        $rules = [
            'nama_pelanggan' => ['label' => 'Nama pelanggan', 'rules' => 'permit_empty|max_length[100]'],
            'no_resep'       => ['label' => 'Nomor resep', 'rules' => 'permit_empty|max_length[50]'],
            'metode'         => ['label' => 'Metode bayar', 'rules' => 'required|in_list[cash,qris,debit]'],
            'jumlah_bayar'   => ['label' => 'Jumlah bayar', 'rules' => 'required|numeric|greater_than_equal_to[0]|less_than[10000000000]'],
        ];
        if (! $this->validateData($data, $rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        // ---- 1. Kumpulkan keranjang; obat yang sama digabung jumlahnya ----
        $obatIds = (array) $this->request->getPost('obat_id');
        $jumlahs = (array) $this->request->getPost('jumlah');
        $keranjang = [];
        foreach ($obatIds as $i => $obatId) {
            $obatId = (int) $obatId;
            if ($obatId <= 0) {
                continue;
            }
            $jumlah = (int) ($jumlahs[$i] ?? 0);
            if ($jumlah < 1 || $jumlah > 999) {
                return $this->backWithErrors('Jumlah setiap obat harus antara 1 dan 999.');
            }
            $keranjang[$obatId] = ($keranjang[$obatId] ?? 0) + $jumlah;
        }
        if ($keranjang === []) {
            return $this->backWithErrors('Pilih minimal satu obat yang dijual.');
        }

        // ---- 2. Ambil data obat dari basis data; harga TIDAK diambil dari formulir ----
        $obatModel = new ObatModel();
        $daftarObat = [];
        foreach ($obatModel->whereIn('id', array_keys($keranjang))->findAll() as $o) {
            $daftarObat[$o['id']] = $o;
        }

        $hariIni = date('Y-m-d');
        $total   = 0.0;
        $baris   = [];
        $perluResep = false;

        foreach ($keranjang as $obatId => $jumlah) {
            $obat = $daftarObat[$obatId] ?? null;
            if (! $obat) {
                return $this->backWithErrors('Obat yang dipilih tidak ditemukan.');
            }
            if ($obat['tanggal_kadaluarsa'] < $hariIni) {
                return $this->backWithErrors("{$obat['nama_obat']} sudah kedaluwarsa dan tidak boleh dijual.");
            }
            if ($obat['stok'] < $jumlah) {
                return $this->backWithErrors("Stok {$obat['nama_obat']} tidak mencukupi (tersisa {$obat['stok']} {$obat['satuan']}).");
            }
            if ($obat['golongan'] === 'keras') {
                $perluResep = true;
            }

            $subtotal = (float) $obat['harga_jual'] * $jumlah;
            $total   += $subtotal;
            $baris[]  = ['obat_id' => $obatId, 'jumlah' => $jumlah, 'harga' => (float) $obat['harga_jual'], 'subtotal' => $subtotal];
        }

        // Obat golongan keras hanya boleh dijual dengan nomor resep dokter
        if ($perluResep && $data['no_resep'] === '') {
            return $this->backWithErrors('Terdapat obat golongan keras. Nomor resep dokter wajib diisi.');
        }

        $bayar = (float) $data['jumlah_bayar'];
        if ($bayar < $total) {
            return $this->backWithErrors('Jumlah bayar harus sama dengan atau lebih besar dari total belanja (' . rupiah($total) . ').');
        }

        // ---- 3. Simpan nota, rincian, dan kurangi stok dalam satu transaksi ----
        $db = db_connect();
        $db->transBegin();

        try {
            $penjualanId = (new PenjualanModel())->insert([
                'no_nota'        => 'K24-' . date('YmdHis') . random_int(10, 99),
                'user_id'        => (int) session()->get('user_id'),
                'nama_pelanggan' => $data['nama_pelanggan'] ?: null,
                'no_resep'       => $data['no_resep'] ?: null,
                'total'          => $total,
                'jumlah_bayar'   => $bayar,
                'kembalian'      => $bayar - $total,
                'metode'         => $data['metode'],
            ]);
            if (! $penjualanId) {
                throw new \RuntimeException('Gagal menyimpan nota penjualan.');
            }

            $detailModel = new DetailPenjualanModel();
            foreach ($baris as $b) {
                $detailModel->insert([
                    'penjualan_id' => $penjualanId,
                    'obat_id'      => $b['obat_id'],
                    'jumlah'       => $b['jumlah'],
                    'harga_satuan' => $b['harga'],
                    'subtotal'     => $b['subtotal'],
                ]);

                // Pengurangan stok bersyarat: hanya berhasil jika stok masih cukup
                $db->table('obat')
                    ->set('stok', 'stok - ' . (int) $b['jumlah'], false)
                    ->where('id', $b['obat_id'])
                    ->where('stok >=', $b['jumlah'])
                    ->update();
                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException('Stok obat berubah saat transaksi diproses.');
                }
            }

            if (! $db->transStatus()) {
                throw new \RuntimeException('Transaksi basis data gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Penjualan::store gagal: ' . $e->getMessage());

            return $this->backWithErrors('Transaksi gagal disimpan. Silakan coba lagi.');
        }

        return redirect()->to(base_url('penjualan/struk/' . $penjualanId))->with('success', 'Transaksi berhasil disimpan.');
    }

    public function struk($id)
    {
        $penjualan = (new PenjualanModel())->getLengkap((int) $id);
        if (! $penjualan) {
            return redirect()->to(base_url('penjualan'))->with('error', 'Data penjualan tidak ditemukan.');
        }

        return view('penjualan/struk', [
            'penjualan' => $penjualan,
            'items'     => (new DetailPenjualanModel())->getItems((int) $id),
        ]);
    }
}
