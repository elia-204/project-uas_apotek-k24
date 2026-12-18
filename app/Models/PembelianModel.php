<?php

namespace App\Models;

use CodeIgniter\Model;

class PembelianModel extends Model
{
    protected $table         = 'pembelian';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['no_faktur', 'supplier_id', 'user_id', 'tanggal', 'total', 'catatan'];
    protected $useTimestamps = true;

    /** Satu pembelian lengkap dengan nama supplier dan petugas yang mencatat. */
    public function getLengkap(int $id): ?array
    {
        return $this->db->table('pembelian')
            ->select('pembelian.*, supplier.nama_supplier, supplier.telepon, users.username AS pencatat')
            ->join('supplier', 'supplier.id = pembelian.supplier_id', 'left')
            ->join('users', 'users.id = pembelian.user_id', 'left')
            ->where('pembelian.id', $id)
            ->get()->getRowArray();
    }

    public function getDaftar(): array
    {
        return $this->db->table('pembelian')
            ->select('pembelian.*, supplier.nama_supplier, users.username AS pencatat')
            ->join('supplier', 'supplier.id = pembelian.supplier_id', 'left')
            ->join('users', 'users.id = pembelian.user_id', 'left')
            ->orderBy('pembelian.id', 'DESC')
            ->get()->getResultArray();
    }
}
