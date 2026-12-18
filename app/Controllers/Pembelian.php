<?php

namespace App\Controllers;

use App\Models\DetailPembelianModel;
use App\Models\ObatModel;
use App\Models\PembelianModel;
use App\Models\SupplierModel;

class Pembelian extends BaseController
{
    public function index()
    {
        return view('pembelian/index', [
            'title'     => 'Pembelian Obat',
            'pembelian' => (new PembelianModel())->getDaftar(),
        ]);
    }

    public function create()
    {
        return view('pembelian/create', [
            'title'    => 'Catat Pembelian Obat',
            'supplier' => (new SupplierModel())->orderBy('nama_supplier')->findAll(),
            'obat'     => (new ObatModel())->orderBy('nama_obat')->findAll(),
        ]);
    }

    public function store()
    {
        $data = [
            'supplier_id' => (int) $this->request->getPost('supplier_id'),
            'tanggal'     => (string) $this->request->getPost('tanggal'),
            'catatan'     => trim((string) $this->request->getPost('catatan')),
        ];
        $rules = [
            'supplier_id' => ['label' => 'Supplier', 'rules' => 'required|is_not_unique[supplier.id]'],
            'tanggal'     => ['label' => 'Tanggal', 'rules' => 'required|valid_date[Y-m-d]'],
            'catatan'     => ['label' => 'Catatan', 'rules' => 'permit_empty|max_length[255]'],
        ];
        if (! $this->validateData($data, $rules)) {
            return $this->backWithErrors($this->validator->getErrors());
        }

        // ---- Baca baris obat yang dibeli ----
        $obatIds = (array) $this->request->getPost('obat_id');
        $jumlahs = (array) $this->request->getPost('jumlah');
        $hargas  = (array) $this->request->getPost('harga_beli');

        $obatModel = new ObatModel();
        $baris     = [];
        $total     = 0.0;

        foreach ($obatIds as $i => $obatId) {
            $obatId = (int) $obatId;
            if ($obatId <= 0) {
                continue; // baris kosong diabaikan
            }
            $jumlah = (int) ($jumlahs[$i] ?? 0);
            $harga  = (float) ($hargas[$i] ?? 0);

            $obat = $obatModel->find($obatId);
            if (! $obat) {
                return $this->backWithErrors('Obat yang dipilih tidak ditemukan.');
            }
            if ($jumlah < 1 || $jumlah > 100000) {
                return $this->backWithErrors("Jumlah untuk {$obat['nama_obat']} harus 1 sampai 100.000.");
            }
            if ($harga <= 0) {
                return $this->backWithErrors("Harga beli untuk {$obat['nama_obat']} harus lebih besar dari nol.");
            }

            $subtotal = $jumlah * $harga;
            $total   += $subtotal;
            $baris[]  = ['obat' => $obat, 'jumlah' => $jumlah, 'harga' => $harga, 'subtotal' => $subtotal];
        }

        if ($baris === []) {
            return $this->backWithErrors('Pilih minimal satu obat yang dibeli.');
        }

        // ---- Simpan dalam satu transaksi: faktur, rincian, dan penambahan stok ----
        $db = db_connect();
        $db->transBegin();

        try {
            $pembelianModel = new PembelianModel();
            $pembelianId = $pembelianModel->insert([
                'no_faktur'   => $this->buatNoFaktur($data['tanggal']),
                'supplier_id' => $data['supplier_id'],
                'user_id'     => (int) session()->get('user_id'),
                'tanggal'     => $data['tanggal'],
                'total'       => $total,
                'catatan'     => $data['catatan'] ?: null,
            ]);
            if (! $pembelianId) {
                throw new \RuntimeException('Gagal menyimpan faktur pembelian.');
            }

            $detailModel = new DetailPembelianModel();
            $peringatan  = [];
            foreach ($baris as $b) {
                $detailModel->insert([
                    'pembelian_id' => $pembelianId,
                    'obat_id'      => $b['obat']['id'],
                    'jumlah'       => $b['jumlah'],
                    'harga_beli'   => $b['harga'],
                    'subtotal'     => $b['subtotal'],
                ]);

                // Stok bertambah; harga beli terakhir disimpan pada data obat
                $db->table('obat')
                    ->set('stok', 'stok + ' . (int) $b['jumlah'], false)
                    ->set('harga_beli', $b['harga'])
                    ->where('id', $b['obat']['id'])
                    ->update();

                if ($b['harga'] > (float) $b['obat']['harga_jual']) {
                    $peringatan[] = $b['obat']['nama_obat'];
                }
            }

            if (! $db->transStatus()) {
                throw new \RuntimeException('Transaksi basis data gagal.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Pembelian::store gagal: ' . $e->getMessage());

            return $this->backWithErrors('Pembelian gagal disimpan. Silakan coba lagi.');
        }

        $pesan = 'Pembelian berhasil dicatat dan stok obat bertambah.';
        if ($peringatan !== []) {
            $pesan .= ' Perhatian: harga beli terbaru lebih tinggi dari harga jual untuk ' . implode(', ', $peringatan) . '.';
        }

        return redirect()->to(base_url('pembelian/detail/' . $pembelianId))->with('success', $pesan);
    }

    public function detail($id)
    {
        $pembelian = (new PembelianModel())->getLengkap((int) $id);
        if (! $pembelian) {
            return redirect()->to(base_url('pembelian'))->with('error', 'Data pembelian tidak ditemukan.');
        }

        return view('pembelian/detail', [
            'title'     => 'Detail Pembelian',
            'pembelian' => $pembelian,
            'items'     => (new DetailPembelianModel())->getItems((int) $id),
        ]);
    }

    /** Format nomor faktur: PB-YYYYMMDD-NNN (NNN = urutan pembelian pada tanggal tersebut). */
    private function buatNoFaktur(string $tanggal): string
    {
        $prefix = 'PB-' . date('Ymd', strtotime($tanggal)) . '-';
        $urutan = (new PembelianModel())->like('no_faktur', $prefix, 'after')->countAllResults() + 1;

        return $prefix . str_pad((string) $urutan, 3, '0', STR_PAD_LEFT);
    }
}
