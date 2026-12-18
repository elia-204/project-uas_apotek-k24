<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php
$hariIni     = date('Y-m-d');
$batasSegera = date('Y-m-d', strtotime('+90 days'));
$labelGol    = ['bebas' => 'Bebas', 'bebas_terbatas' => 'Bebas Terbatas', 'keras' => 'Keras'];
$warnaGol    = ['bebas' => 'success', 'bebas_terbatas' => 'primary', 'keras' => 'danger'];
?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0"><i class="bi bi-capsule"></i> Daftar Obat</h5>
        <div class="d-flex gap-2">
            <form action="<?= base_url('obat') ?>" method="get" class="d-flex gap-1">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama / kode obat" value="<?= esc($kata) ?>">
                <button class="btn btn-outline-primary btn-sm" type="submit"><i class="bi bi-search"></i></button>
            </form>
            <a href="<?= base_url('obat/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Obat</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead>
                <tr><th>Kode</th><th>Nama Obat</th><th>Kategori</th><th>Golongan</th><th class="text-end">Harga Jual</th><th class="text-end">Stok</th><th>Kedaluwarsa</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            <?php foreach ($obat as $o): ?>
                <tr>
                    <td><span class="badge bg-dark"><?= esc($o['kode_obat']) ?></span></td>
                    <td><?= esc($o['nama_obat']) ?></td>
                    <td><?= esc($o['nama_kategori'] ?? '-') ?></td>
                    <td><span class="badge bg-<?= $warnaGol[$o['golongan']] ?>"><?= $labelGol[$o['golongan']] ?></span></td>
                    <td class="text-end"><?= rupiah($o['harga_jual']) ?></td>
                    <td class="text-end">
                        <?php $menipis = $o['stok'] <= $o['stok_minimum']; ?>
                        <span class="badge bg-<?= $menipis ? 'warning text-dark' : 'secondary' ?>"><?= (int) $o['stok'] ?> <?= esc($o['satuan']) ?></span>
                    </td>
                    <td>
                        <?= date('d-m-Y', strtotime($o['tanggal_kadaluarsa'])) ?>
                        <?php if ($o['tanggal_kadaluarsa'] < $hariIni): ?>
                            <span class="badge bg-danger">Kedaluwarsa</span>
                        <?php elseif ($o['tanggal_kadaluarsa'] <= $batasSegera): ?>
                            <span class="badge bg-warning text-dark">Segera</span>
                        <?php endif; ?>
                    </td>
                    <td class="text-nowrap">
                        <a href="<?= base_url('obat/edit/' . $o['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                        <?= tombol_hapus(base_url('obat/delete/' . $o['id']), 'Hapus obat ini?') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (! $obat): ?><tr><td colspan="8" class="text-center text-muted">Data obat tidak ditemukan.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
