<?php

namespace App\Controllers;

use App\Models\ObatModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $db   = db_connect();
        $obat = new ObatModel();

        // Batas hari ini mengikuti zona waktu aplikasi (Asia/Jayapura)
        $awalHari  = date('Y-m-d 00:00:00');
        $awalBesok = date('Y-m-d 00:00:00', strtotime('+1 day'));

        $penjualanHariIni = $db->table('penjualan')
            ->select('COALESCE(SUM(total), 0) AS omzet, COUNT(id) AS jumlah')
            ->where('created_at >=', $awalHari)
            ->where('created_at <', $awalBesok)
            ->get()->getRowArray();

        $data = [
            'title'            => 'Dashboard Apotek',
            'total_obat'       => $obat->countAllResults(),
            'total_supplier'   => $db->table('supplier')->countAllResults(),
            'jumlah_menipis'   => count($obat->getStokMenipis()),
            'jumlah_kadaluarsa' => count($obat->getKadaluarsa(90)),
            'omzet_hari_ini'   => (float) $penjualanHariIni['omzet'],
            'transaksi_hari_ini' => (int) $penjualanHariIni['jumlah'],
            'daftar_menipis'   => $obat->getStokMenipis(5),
            'daftar_kadaluarsa' => $obat->getKadaluarsa(90, 5),
        ];

        return view('dashboard/index', $data);
    }
}
