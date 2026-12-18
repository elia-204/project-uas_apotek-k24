<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h5 class="mb-0"><i class="bi bi-file-earmark-excel text-success"></i> Laporan Penjualan (Excel)</h5></div>
            <div class="card-body">
                <p class="text-muted">Unduh seluruh nota penjualan pada periode berjalan beserta total omzetnya.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= base_url('laporan/penjualan?tipe=harian') ?>" class="btn btn-success"><i class="bi bi-download"></i> Harian</a>
                    <a href="<?= base_url('laporan/penjualan?tipe=mingguan') ?>" class="btn btn-success"><i class="bi bi-download"></i> Mingguan</a>
                    <a href="<?= base_url('laporan/penjualan?tipe=bulanan') ?>" class="btn btn-success"><i class="bi bi-download"></i> Bulanan</a>
                    <a href="<?= base_url('laporan/penjualan?tipe=tahunan') ?>" class="btn btn-success"><i class="bi bi-download"></i> Tahunan</a>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm h-100">
            <div class="card-header"><h5 class="mb-0"><i class="bi bi-file-earmark-excel text-success"></i> Laporan Stok Obat (Excel)</h5></div>
            <div class="card-body">
                <p class="text-muted">Daftar seluruh obat beserta stok, harga, tanggal kedaluwarsa, dan status stok.</p>
                <a href="<?= base_url('laporan/stok') ?>" class="btn btn-primary"><i class="bi bi-download"></i> Unduh Stok Obat</a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
