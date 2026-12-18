<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $ubah = $user !== null; ?>
<div class="card shadow-sm" style="max-width: 640px;">
    <div class="card-header"><h5 class="mb-0"><?= $ubah ? 'Ubah Pengguna' : 'Tambah Pengguna Baru' ?></h5></div>
    <div class="card-body">
        <form action="<?= base_url($ubah ? 'users/update/' . $user['id'] : 'users/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" minlength="3" maxlength="50" required
                       value="<?= esc(old('username', $user['username'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" maxlength="100" required
                       value="<?= esc(old('email', $user['email'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Password <?= $ubah ? '<small class="text-muted">(kosongkan jika tidak diganti)</small>' : '' ?></label>
                <input type="password" name="password" class="form-control" minlength="6" maxlength="72" <?= $ubah ? '' : 'required' ?>>
            </div>
            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-select" required>
                    <?php foreach (['admin' => 'Admin', 'apoteker' => 'Apoteker', 'kasir' => 'Kasir'] as $v => $l): ?>
                        <option value="<?= $v ?>" <?= old('role', $user['role'] ?? 'kasir') === $v ? 'selected' : '' ?>><?= $l ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('users') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
