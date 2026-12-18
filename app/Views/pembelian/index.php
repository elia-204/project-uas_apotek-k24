<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-box-seam"></i> Riwayat Pembelian Obat</h5>
        <a href="<?= base_url('pembelian/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Catat Pembelian</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>No. Faktur</th><th>Tanggal</th><th>Supplier</th><th class="text-end">Total</th><th>Dicatat Oleh</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($pembelian as $p): ?>
                <tr>
                    <td><span class="badge bg-dark"><?= esc($p['no_faktur']) ?></span></td>
                    <td><?= date('d-m-Y', strtotime($p['tanggal'])) ?></td>
                    <td><?= esc($p['nama_supplier'] ?? '-') ?></td>
                    <td class="text-end"><?= rupiah($p['total']) ?></td>
                    <td><?= esc($p['pencatat'] ?? '-') ?></td>
                    <td><a href="<?= base_url('pembelian/detail/' . $p['id']) ?>" class="btn btn-outline-primary btn-sm"><i class="bi bi-eye"></i> Detail</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $pembelian): ?><tr><td colspan="6" class="text-center text-muted">Belum ada pembelian.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
