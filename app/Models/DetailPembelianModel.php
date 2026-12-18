<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPembelianModel extends Model
{
    protected $table         = 'detail_pembelian';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['pembelian_id', 'obat_id', 'jumlah', 'harga_beli', 'subtotal'];
    protected $useTimestamps = false;

    public function getItems(int $pembelianId): array
    {
        return $this->db->table('detail_pembelian')
            ->select('detail_pembelian.*, obat.kode_obat, obat.nama_obat, obat.satuan')
            ->join('obat', 'obat.id = detail_pembelian.obat_id', 'left')
            ->where('detail_pembelian.pembelian_id', $pembelianId)
            ->get()->getResultArray();
    }
}
