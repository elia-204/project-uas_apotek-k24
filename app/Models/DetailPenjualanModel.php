<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPenjualanModel extends Model
{
    protected $table         = 'detail_penjualan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['penjualan_id', 'obat_id', 'jumlah', 'harga_satuan', 'subtotal'];
    protected $useTimestamps = false;

    public function getItems(int $penjualanId): array
    {
        return $this->db->table('detail_penjualan')
            ->select('detail_penjualan.*, obat.kode_obat, obat.nama_obat, obat.satuan, obat.golongan')
            ->join('obat', 'obat.id = detail_penjualan.obat_id', 'left')
            ->where('detail_penjualan.penjualan_id', $penjualanId)
            ->get()->getResultArray();
    }
}
