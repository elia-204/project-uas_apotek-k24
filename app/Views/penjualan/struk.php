<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Struk <?= esc($penjualan['no_nota']) ?></title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 13px; width: 300px; margin: 0 auto; padding: 10px; }
        .tengah { text-align: center; }
        .garis { border-top: 1px dashed #000; margin: 6px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 1px 0; vertical-align: top; }
        .kanan { text-align: right; }
        @media print { .no-print { display: none; } }
    </style>
</head>

<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak</button>
        <a href="<?= base_url('penjualan') ?>">Kembali</a>
    </div>

    <div class="tengah">
        <strong>APOTEK K24</strong><br>
        Jl. Sehat No. 24, Jayapura<br>
        Telp: 0967-000-024 (Buka 24 Jam)
    </div>
    <div class="garis"></div>
    No. Nota : <?= esc($penjualan['no_nota']) ?><br>
    Tanggal  : <?= date('d-m-Y H:i', strtotime($penjualan['created_at'])) ?><br>
    Kasir    : <?= esc($penjualan['kasir'] ?? '-') ?><br>
    Pelanggan: <?= esc($penjualan['nama_pelanggan'] ?? '-') ?><br>
    <?php if ($penjualan['no_resep']): ?>No. Resep: <?= esc($penjualan['no_resep']) ?><br><?php endif; ?>
    <div class="garis"></div>

    <table>
        <?php foreach ($items as $it): ?>
            <tr><td colspan="2"><?= esc($it['nama_obat']) ?></td></tr>
            <tr>
                <td><?= (int) $it['jumlah'] ?> x <?= rupiah($it['harga_satuan'], false) ?></td>
                <td class="kanan"><?= rupiah($it['subtotal'], false) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
    <div class="garis"></div>
    <table>
        <tr><td>Total</td><td class="kanan"><?= rupiah($penjualan['total']) ?></td></tr>
        <tr><td>Bayar (<?= esc(strtoupper($penjualan['metode'])) ?>)</td><td class="kanan"><?= rupiah($penjualan['jumlah_bayar']) ?></td></tr>
        <tr><td>Kembali</td><td class="kanan"><?= rupiah($penjualan['kembalian']) ?></td></tr>
    </table>
    <div class="garis"></div>
    <div class="tengah">-- Terima Kasih --<br>Semoga Lekas Sembuh</div>
</body>

</html>
