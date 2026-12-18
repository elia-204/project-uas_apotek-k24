<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<?php $ubah = $obat !== null; ?>
<div class="card shadow-sm" style="max-width: 860px;">
    <div class="card-header"><h5 class="mb-0"><?= $ubah ? 'Ubah Data Obat' : 'Tambah Obat Baru' ?></h5></div>
    <div class="card-body">
        <form action="<?= base_url($ubah ? 'obat/update/' . $obat['id'] : 'obat/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Kode Obat</label>
                    <input type="text" name="kode_obat" class="form-control" maxlength="30" required placeholder="OBT-016"
                           value="<?= esc(old('kode_obat', $obat['kode_obat'] ?? '')) ?>">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Nama Obat</label>
                    <input type="text" name="nama_obat" class="form-control" maxlength="120" required
                           value="<?= esc(old('nama_obat', $obat['nama_obat'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k['id'] ?>" <?= (string) old('kategori_id', $obat['kategori_id'] ?? '') === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Golongan</label>
                    <select name="golongan" class="form-select" required>
                        <?php foreach (['bebas' => 'Bebas', 'bebas_terbatas' => 'Bebas Terbatas', 'keras' => 'Keras (wajib resep)'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= old('golongan', $obat['golongan'] ?? 'bebas') === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control" maxlength="20" required placeholder="strip / botol / box"
                           value="<?= esc(old('satuan', $obat['satuan'] ?? '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" class="form-control" min="0" step="any" required
                           value="<?= esc(old('harga_beli', isset($obat['harga_beli']) ? (float) $obat['harga_beli'] : '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Harga Jual (Rp)</label>
                    <input type="number" name="harga_jual" class="form-control" min="0" step="any" required
                           value="<?= esc(old('harga_jual', isset($obat['harga_jual']) ? (float) $obat['harga_jual'] : '')) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok Minimum</label>
                    <input type="number" name="stok_minimum" class="form-control" min="0" required
                           value="<?= esc(old('stok_minimum', $obat['stok_minimum'] ?? 10)) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Stok <?= $ubah ? '(diubah lewat pembelian/penjualan)' : 'Awal' ?></label>
                    <?php if ($ubah): ?>
                        <input type="number" class="form-control" value="<?= (int) $obat['stok'] ?>" disabled>
                    <?php else: ?>
                        <input type="number" name="stok" class="form-control" min="0" required value="<?= esc(old('stok', 0)) ?>">
                    <?php endif; ?>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tanggal Kedaluwarsa</label>
                    <input type="date" name="tanggal_kadaluarsa" class="form-control" required
                           value="<?= esc(old('tanggal_kadaluarsa', $obat['tanggal_kadaluarsa'] ?? '')) ?>">
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
                <a href="<?= base_url('obat') ?>" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>
