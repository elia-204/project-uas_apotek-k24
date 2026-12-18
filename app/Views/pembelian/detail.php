<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm" style="max-width: 900px;">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-receipt"></i> Faktur <?= esc($pembelian['no_faktur']) ?></h5>
        <a href="<?= base_url('pembelian') ?>" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <small class="text-muted">Supplier</small>
                <div class="fw-bold"><?= esc($pembelian['nama_supplier'] ?? '-') ?></div>
                <small><?= esc($pembelian['telepon'] ?? '') ?></small>
            </div>
            <div class="col-md-6">
                <small class="text-muted">Tanggal / Dicatat oleh</small>
                <div class="fw-bold"><?= date('d-m-Y', strtotime($pembelian['tanggal'])) ?> · <?= esc($pembelian['pencatat'] ?? '-') ?></div>
                <small><?= esc($pembelian['catatan'] ?? '') ?></small>
            </div>
        </div>
        <table class="table table-bordered align-middle">
            <thead class="table-light"><tr><th>Kode</th><th>Nama Obat</th><th class="text-end">Jumlah</th><th class="text-end">Harga Beli</th><th class="text-end">Subtotal</th></tr></thead>
            <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td><?= esc($it['kode_obat']) ?></td>
                    <td><?= esc($it['nama_obat']) ?></td>
                    <td class="text-end"><?= (int) $it['jumlah'] ?> <?= esc($it['satuan']) ?></td>
                    <td class="text-end"><?= rupiah($it['harga_beli']) ?></td>
                    <td class="text-end"><?= rupiah($it['subtotal']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="table-success"><th colspan="4" class="text-end">Total Pembelian</th><th class="text-end"><?= rupiah($pembelian['total']) ?></th></tr></tfoot>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
