<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $ubah = $supplier !== null; ?>
<div class="card shadow-sm" style="max-width: 640px;">
    <div class="card-header"><h5 class="mb-0"><?= $ubah ? 'Ubah Supplier' : 'Tambah Supplier Baru' ?></h5></div>
    <div class="card-body">
        <form action="<?= base_url($ubah ? 'supplier/update/' . $supplier['id'] : 'supplier/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Supplier</label>
                <input type="text" name="nama_supplier" class="form-control" maxlength="100" required
                       value="<?= esc(old('nama_supplier', $supplier['nama_supplier'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control" minlength="8" maxlength="20" required
                       value="<?= esc(old('telepon', $supplier['telepon'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Alamat <small class="text-muted">(opsional)</small></label>
                <textarea name="alamat" class="form-control" rows="3" maxlength="500"><?= esc(old('alamat', $supplier['alamat'] ?? '')) ?></textarea>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('supplier') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
