<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-cart-check"></i> Riwayat Penjualan</h5>
        <a href="<?= base_url('penjualan/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Transaksi Baru</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>No. Nota</th><th>Waktu</th><th>Pelanggan</th><th class="text-center">Item</th><th class="text-end">Total</th><th>Metode</th><th>Kasir</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($penjualan as $p): ?>
                <tr>
                    <td><span class="badge bg-dark"><?= esc($p['no_nota']) ?></span></td>
                    <td><?= date('d-m-Y H:i', strtotime($p['created_at'])) ?></td>
                    <td><?= esc($p['nama_pelanggan'] ?? '-') ?><?= $p['no_resep'] ? ' <span class="badge bg-danger">Resep</span>' : '' ?></td>
                    <td class="text-center"><?= (int) $p['jumlah_item'] ?></td>
                    <td class="text-end"><?= rupiah($p['total']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= esc(strtoupper($p['metode'])) ?></span></td>
                    <td><?= esc($p['kasir'] ?? '-') ?></td>
                    <td><a href="<?= base_url('penjualan/struk/' . $p['id']) ?>" class="btn btn-outline-primary btn-sm" title="Struk"><i class="bi bi-printer"></i></a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $penjualan): ?><tr><td colspan="8" class="text-center text-muted">Belum ada transaksi.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
