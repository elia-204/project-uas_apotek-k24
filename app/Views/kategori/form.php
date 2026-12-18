<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $ubah = $kategori !== null; ?>
<div class="card shadow-sm" style="max-width: 640px;">
    <div class="card-header"><h5 class="mb-0"><?= $ubah ? 'Ubah Kategori' : 'Tambah Kategori Baru' ?></h5></div>
    <div class="card-body">
        <form action="<?= base_url($ubah ? 'kategori/update/' . $kategori['id'] : 'kategori/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="nama_kategori" class="form-control" maxlength="60" required
                       value="<?= esc(old('nama_kategori', $kategori['nama_kategori'] ?? '')) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan <small class="text-muted">(opsional)</small></label>
                <input type="text" name="keterangan" class="form-control" maxlength="255"
                       value="<?= esc(old('keterangan', $kategori['keterangan'] ?? '')) ?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
            <a href="<?= base_url('kategori') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
