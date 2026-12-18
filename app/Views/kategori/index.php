<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-tags"></i> Daftar Kategori</h5>
        <a href="<?= base_url('kategori/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>#</th><th>Nama Kategori</th><th>Keterangan</th><th class="text-center">Jumlah Obat</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($kategori as $i => $k): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($k['nama_kategori']) ?></td>
                    <td><?= esc($k['keterangan'] ?? '-') ?></td>
                    <td class="text-center"><span class="badge bg-secondary"><?= (int) $k['jumlah_obat'] ?></span></td>
                    <td>
                        <a href="<?= base_url('kategori/edit/' . $k['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                        <?= tombol_hapus(base_url('kategori/delete/' . $k['id']), 'Hapus kategori ini?') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
