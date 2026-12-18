<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-truck"></i> Daftar Supplier</h5>
        <a href="<?= base_url('supplier/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Supplier</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>#</th><th>Nama Supplier</th><th>Telepon</th><th>Alamat</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($supplier as $i => $s): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($s['nama_supplier']) ?></td>
                    <td><?= esc($s['telepon']) ?></td>
                    <td><?= esc($s['alamat'] ?? '-') ?></td>
                    <td>
                        <a href="<?= base_url('supplier/edit/' . $s['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                        <?= tombol_hapus(base_url('supplier/delete/' . $s['id']), 'Hapus supplier ini?') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
