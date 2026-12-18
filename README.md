# Apotek K24 - Sistem Informasi Apotek (CodeIgniter 4)

Aplikasi web untuk mengelola apotek: data obat, kategori, supplier, pembelian (stok masuk),
penjualan kasir dengan cetak struk, dashboard peringatan stok/kedaluwarsa, dan laporan Excel.

## Fitur
- Login berbasis session + 3 role: **admin**, **apoteker**, **kasir**
- CRUD Kategori, Supplier, Obat (pencarian), Pengguna
- Pembelian multi-obat -> stok bertambah, harga beli terakhir diperbarui (transaksi DB)
- Penjualan multi-obat -> total dihitung di server dari harga DB, stok berkurang bersyarat
  (`stok >= jumlah`), menolak obat kedaluwarsa, **wajib nomor resep untuk obat golongan keras**
- Struk penjualan siap cetak
- Dashboard: omzet hari ini, stok menipis, obat kedaluwarsa / segera kedaluwarsa
- Laporan Excel: penjualan (harian/mingguan/bulanan/tahunan) dan stok obat

## Hak akses
| Fitur                                   | Admin | Apoteker | Kasir |
|-----------------------------------------|:-----:|:--------:|:-----:|
| Dashboard                               |  Ya   |    Ya    |  Ya   |
| Penjualan (kasir, struk)                |  Ya   |    -     |  Ya   |
| Obat, Kategori, Supplier, Pembelian     |  Ya   |    Ya    |  -    |
| Laporan Excel                           |  Ya   |    Ya    |  -    |
| Pengguna                                |  Ya   |    -     |  -    |

## Kebutuhan
PHP 8.2+ (ekstensi intl, mbstring, mysqli, xml, zip, gd), MariaDB/MySQL, Composer (jika folder `vendor` belum ada).

## Cara menjalankan
1. Impor `apotek_k24.sql` (ada di luar folder project) melalui phpMyAdmin/HeidiSQL.
2. Sesuaikan koneksi database pada `.env` bila perlu (default: root tanpa password, database `apotek_k24`).
3. Jalankan `composer install` bila `vendor` belum ada.
4. Jalankan `php spark serve` lalu buka http://localhost:8080

## Akun bawaan
| Username | Password    | Role     |
|----------|-------------|----------|
| admin    | admin123    | admin    |
| apoteker | apoteker123 | apoteker |
| kasir    | kasir123    | kasir    |

Segera ganti password setelah login pertama. Bootstrap dimuat dari CDN (butuh internet).
