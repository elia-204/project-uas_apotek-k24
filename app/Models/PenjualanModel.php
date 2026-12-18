<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table         = 'penjualan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'no_nota', 'user_id', 'nama_pelanggan', 'no_resep',
        'total', 'jumlah_bayar', 'kembalian', 'metode',
    ];
    protected $useTimestamps = true;

    /** Riwayat penjualan beserta nama kasir dan jumlah jenis obat per nota. */
    public function getDaftar(): array
    {
        return $this->db->table('penjualan')
            ->select('penjualan.*, users.username AS kasir, COUNT(detail_penjualan.id) AS jumlah_item')
            ->join('users', 'users.id = penjualan.user_id', 'left')
            ->join('detail_penjualan', 'detail_penjualan.penjualan_id = penjualan.id', 'left')
            ->groupBy('penjualan.id')
            ->orderBy('penjualan.id', 'DESC')
            ->get()->getResultArray();
    }

    public function getLengkap(int $id): ?array
    {
        return $this->db->table('penjualan')
            ->select('penjualan.*, users.username AS kasir')
            ->join('users', 'users.id = penjualan.user_id', 'left')
            ->where('penjualan.id', $id)
            ->get()->getRowArray();
    }
}
