<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people"></i> Manajemen Pengguna</h5>
        <a href="<?= base_url('users/create') ?>" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
    </div>
    <div class="table-responsive">
        <table class="table table-striped align-middle mb-0">
            <thead><tr><th>#</th><th>Username</th><th>Email</th><th>Role</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php foreach ($users as $i => $u): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td><?= esc($u['username']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><span class="badge bg-primary"><?= esc($u['role']) ?></span></td>
                    <td>
                        <a href="<?= base_url('users/edit/' . $u['id']) ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i> Edit</a>
                        <?php if ((int) $u['id'] !== (int) session()->get('user_id')): ?>
                            <?= tombol_hapus(base_url('users/delete/' . $u['id']), 'Hapus pengguna ini?') ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
