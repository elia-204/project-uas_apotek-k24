<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $hariIni = date('Y-m-d'); ?>

<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3">
        <div class="card text-bg-primary h-100"><div class="card-body">
            <h5 class="card-title">Jenis Obat</h5><h2 class="mb-0"><?= (int) $total_obat ?></h2>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-bg-warning h-100"><div class="card-body">
            <h5 class="card-title">Stok Menipis</h5><h2 class="mb-0"><?= (int) $jumlah_menipis ?></h2>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-bg-danger h-100"><div class="card-body">
            <h5 class="card-title">Kedaluwarsa ≤ 90 hari</h5><h2 class="mb-0"><?= (int) $jumlah_kadaluarsa ?></h2>
        </div></div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="card text-bg-info h-100"><div class="card-body">
            <h5 class="card-title">Supplier</h5><h2 class="mb-0"><?= (int) $total_supplier ?></h2>
        </div></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card border-success h-100"><div class="card-body">
            <h5 class="text-success"><i class="bi bi-cash-coin"></i> Omzet Hari Ini</h5>
            <h2 class="mb-0"><?= rupiah($omzet_hari_ini) ?></h2>
            <small class="text-muted">Dari seluruh nota penjualan hari ini</small>
        </div></div>
    </div>
    <div class="col-md-6">
        <div class="card border-success h-100"><div class="card-body">
            <h5 class="text-success"><i class="bi bi-receipt"></i> Transaksi Hari Ini</h5>
            <h2 class="mb-0"><?= (int) $transaksi_hari_ini ?></h2>
            <small class="text-muted">Jumlah nota yang tercatat</small>
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-bold"><i class="bi bi-exclamation-triangle text-warning"></i> Stok Menipis</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead><tr><th>Obat</th><th class="text-end">Stok</th><th class="text-end">Min</th></tr></thead>
                    <tbody>
                    <?php foreach ($daftar_menipis as $o): ?>
                        <tr>
                            <td><?= esc($o['nama_obat']) ?></td>
                            <td class="text-end"><span class="badge bg-warning text-dark"><?= (int) $o['stok'] ?> <?= esc($o['satuan']) ?></span></td>
                            <td class="text-end"><?= (int) $o['stok_minimum'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (! $daftar_menipis): ?><tr><td colspan="3" class="text-center text-muted">Semua stok aman.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header fw-bold"><i class="bi bi-calendar-x text-danger"></i> Kedaluwarsa / Segera Kedaluwarsa</div>
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead><tr><th>Obat</th><th>Kedaluwarsa</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php foreach ($daftar_kadaluarsa as $o): ?>
                        <tr>
                            <td><?= esc($o['nama_obat']) ?></td>
                            <td><?= date('d-m-Y', strtotime($o['tanggal_kadaluarsa'])) ?></td>
                            <td>
                                <?php if ($o['tanggal_kadaluarsa'] < $hariIni): ?>
                                    <span class="badge bg-danger">Kedaluwarsa</span>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Segera</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (! $daftar_kadaluarsa): ?><tr><td colspan="3" class="text-center text-muted">Tidak ada obat mendekati kedaluwarsa.</td></tr><?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
