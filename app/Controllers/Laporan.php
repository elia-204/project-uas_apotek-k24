<?php

namespace App\Controllers;

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Laporan extends BaseController
{
    public function index()
    {
        return view('laporan/index', ['title' => 'Laporan Apotek']);
    }

    /** Batas awal (termasuk) dan akhir (tidak termasuk) untuk tiap jenis periode. */
    private function rentangPeriode(string $tipe): array
    {
        switch ($tipe) {
            case 'mingguan':
                return [date('Y-m-d 00:00:00', strtotime('monday this week')), date('Y-m-d 00:00:00', strtotime('monday next week'))];
            case 'bulanan':
                return [date('Y-m-01 00:00:00'), date('Y-m-01 00:00:00', strtotime('first day of next month'))];
            case 'tahunan':
                return [date('Y-01-01 00:00:00'), ((int) date('Y') + 1) . '-01-01 00:00:00'];
            default: // harian
                return [date('Y-m-d 00:00:00'), date('Y-m-d 00:00:00', strtotime('+1 day'))];
        }
    }

    /** Menulis teks sebagai string murni agar isian berawalan "=" tidak dibaca sebagai rumus. */
    private function teks($sheet, string $sel, $nilai): void
    {
        $sheet->setCellValueExplicit($sel, (string) $nilai, DataType::TYPE_STRING);
    }

    public function penjualan()
    {
        $tipe = (string) $this->request->getGet('tipe');
        if (! in_array($tipe, ['harian', 'mingguan', 'bulanan', 'tahunan'], true)) {
            $tipe = 'harian';
        }
        [$awal, $akhir] = $this->rentangPeriode($tipe);

        $db = db_connect();
        $nota = $db->table('penjualan')
            ->select('penjualan.*, users.username AS kasir')
            ->join('users', 'users.id = penjualan.user_id', 'left')
            ->where('penjualan.created_at >=', $awal)
            ->where('penjualan.created_at <', $akhir)
            ->orderBy('penjualan.created_at', 'ASC')
            ->get()->getResultArray();

        // Daftar obat tiap nota digabung menjadi satu kalimat
        $rincian = [];
        foreach ($db->table('detail_penjualan')
            ->select('detail_penjualan.penjualan_id, detail_penjualan.jumlah, obat.nama_obat')
            ->join('obat', 'obat.id = detail_penjualan.obat_id', 'left')
            ->whereIn('detail_penjualan.penjualan_id', $nota ? array_column($nota, 'id') : [0])
            ->get()->getResultArray() as $d) {
            $rincian[$d['penjualan_id']][] = $d['nama_obat'] . ' (' . $d['jumlah'] . 'x)';
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Laporan ' . ucfirst($tipe));

        foreach (['A' => 'NO', 'B' => 'NO NOTA', 'C' => 'TANGGAL', 'D' => 'KASIR', 'E' => 'PELANGGAN', 'F' => 'NO RESEP',
                  'G' => 'OBAT DAN JUMLAH', 'H' => 'TOTAL', 'I' => 'DIBAYAR', 'J' => 'KEMBALIAN', 'K' => 'METODE'] as $kolom => $judul) {
            $this->teks($sheet, $kolom . '1', $judul);
        }
        $sheet->getStyle('A1:K1')->getFont()->setBold(true);

        $baris = 2;
        $totalOmzet = 0.0;
        foreach ($nota as $i => $n) {
            $sheet->setCellValue('A' . $baris, $i + 1);
            $this->teks($sheet, 'B' . $baris, $n['no_nota']);
            $this->teks($sheet, 'C' . $baris, date('d-m-Y H:i', strtotime($n['created_at'])));
            $this->teks($sheet, 'D' . $baris, $n['kasir']);
            $this->teks($sheet, 'E' . $baris, $n['nama_pelanggan'] ?? '-');
            $this->teks($sheet, 'F' . $baris, $n['no_resep'] ?? '-');
            $this->teks($sheet, 'G' . $baris, implode(', ', $rincian[$n['id']] ?? []));
            $sheet->setCellValue('H' . $baris, (float) $n['total']);
            $sheet->setCellValue('I' . $baris, (float) $n['jumlah_bayar']);
            $sheet->setCellValue('J' . $baris, (float) $n['kembalian']);
            $this->teks($sheet, 'K' . $baris, strtoupper($n['metode']));
            $totalOmzet += (float) $n['total'];
            $baris++;
        }

        $this->teks($sheet, 'G' . $baris, 'TOTAL PENJUALAN');
        $sheet->setCellValue('H' . $baris, $totalOmzet);
        $sheet->getStyle('G' . $baris . ':H' . $baris)->getFont()->setBold(true);
        $sheet->getStyle('H2:J' . $baris)->getNumberFormat()->setFormatCode('#,##0');
        foreach (range('A', 'K') as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }

        return $this->unduh($spreadsheet, 'Laporan_Penjualan_' . ucfirst($tipe) . '_' . date('Ymd') . '.xlsx');
    }

    public function stok()
    {
        $obat = db_connect()->table('obat')
            ->select('obat.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = obat.kategori_id', 'left')
            ->orderBy('obat.nama_obat', 'ASC')
            ->get()->getResultArray();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Stok Obat');

        $judul = ['A' => 'NO', 'B' => 'KODE', 'C' => 'NAMA OBAT', 'D' => 'KATEGORI', 'E' => 'GOLONGAN', 'F' => 'SATUAN',
                  'G' => 'STOK', 'H' => 'STOK MIN', 'I' => 'HARGA BELI', 'J' => 'HARGA JUAL', 'K' => 'KEDALUWARSA', 'L' => 'STATUS'];
        foreach ($judul as $kolom => $teks) {
            $this->teks($sheet, $kolom . '1', $teks);
        }
        $sheet->getStyle('A1:L1')->getFont()->setBold(true);

        $batasSegera = date('Y-m-d', strtotime('+90 days'));
        $hariIni = date('Y-m-d');
        $baris = 2;
        foreach ($obat as $i => $o) {
            if ($o['tanggal_kadaluarsa'] < $hariIni) {
                $status = 'KEDALUWARSA';
            } elseif ($o['stok'] <= $o['stok_minimum']) {
                $status = 'STOK MENIPIS';
            } elseif ($o['tanggal_kadaluarsa'] <= $batasSegera) {
                $status = 'SEGERA KEDALUWARSA';
            } else {
                $status = 'AMAN';
            }

            $sheet->setCellValue('A' . $baris, $i + 1);
            $this->teks($sheet, 'B' . $baris, $o['kode_obat']);
            $this->teks($sheet, 'C' . $baris, $o['nama_obat']);
            $this->teks($sheet, 'D' . $baris, $o['nama_kategori']);
            $this->teks($sheet, 'E' . $baris, str_replace('_', ' ', $o['golongan']));
            $this->teks($sheet, 'F' . $baris, $o['satuan']);
            $sheet->setCellValue('G' . $baris, (int) $o['stok']);
            $sheet->setCellValue('H' . $baris, (int) $o['stok_minimum']);
            $sheet->setCellValue('I' . $baris, (float) $o['harga_beli']);
            $sheet->setCellValue('J' . $baris, (float) $o['harga_jual']);
            $this->teks($sheet, 'K' . $baris, date('d-m-Y', strtotime($o['tanggal_kadaluarsa'])));
            $this->teks($sheet, 'L' . $baris, $status);
            $baris++;
        }
        $sheet->getStyle('I2:J' . ($baris - 1))->getNumberFormat()->setFormatCode('#,##0');
        foreach (range('A', 'L') as $kolom) {
            $sheet->getColumnDimension($kolom)->setAutoSize(true);
        }

        return $this->unduh($spreadsheet, 'Laporan_Stok_Obat_' . date('Ymd') . '.xlsx');
    }

    /** Mengirim berkas Excel sebagai unduhan. */
    private function unduh(Spreadsheet $spreadsheet, string $namaFile)
    {
        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $isi = (string) ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $namaFile . '"')
            ->setBody($isi);
    }
}
