<?php

namespace App\Models;

use CodeIgniter\Model;

class ObatModel extends Model
{
    protected $table         = 'obat';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode_obat', 'nama_obat', 'kategori_id', 'satuan', 'golongan',
        'harga_beli', 'harga_jual', 'stok', 'stok_minimum', 'tanggal_kadaluarsa',
    ];
    protected $useTimestamps = true;

    /** Daftar obat beserta nama kategorinya; $kata (opsional) mencari di kode atau nama obat. */
    public function getWithKategori(string $kata = ''): array
    {
        $builder = $this->db->table('obat')
            ->select('obat.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = obat.kategori_id', 'left')
            ->orderBy('obat.nama_obat', 'ASC');

        if ($kata !== '') {
            $builder->groupStart()
                ->like('obat.nama_obat', $kata)
                ->orLike('obat.kode_obat', $kata)
                ->groupEnd();
        }

        return $builder->get()->getResultArray();
    }

    /** Obat yang masih bisa dijual: belum kedaluwarsa dan stok > 0. */
    public function getTersedia(): array
    {
        return $this->where('stok >', 0)
            ->where('tanggal_kadaluarsa >=', date('Y-m-d'))
            ->orderBy('nama_obat', 'ASC')
            ->findAll();
    }

    /** Obat dengan stok sama dengan atau di bawah batas minimum. */
    public function getStokMenipis(int $limit = 0): array
    {
        $builder = $this->db->table('obat')
            ->where('stok <= stok_minimum', null, false)
            ->orderBy('stok', 'ASC');
        if ($limit > 0) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }

    /** Obat yang sudah atau akan kedaluwarsa dalam $hari hari ke depan. */
    public function getKadaluarsa(int $hari = 90, int $limit = 0): array
    {
        $builder = $this->db->table('obat')
            ->where('tanggal_kadaluarsa <=', date('Y-m-d', strtotime("+{$hari} days")))
            ->orderBy('tanggal_kadaluarsa', 'ASC');
        if ($limit > 0) {
            $builder->limit($limit);
        }

        return $builder->get()->getResultArray();
    }
}
