<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm" style="max-width: 980px;">
    <div class="card-header"><h5 class="mb-0"><i class="bi bi-box-seam"></i> Catat Pembelian dari Supplier</h5></div>
    <div class="card-body">
        <form action="<?= base_url('pembelian/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row g-3 mb-3">
                <div class="col-md-5">
                    <label class="form-label">Supplier</label>
                    <select name="supplier_id" class="form-select" required>
                        <option value="">-- Pilih supplier --</option>
                        <?php foreach ($supplier as $s): ?>
                            <option value="<?= $s['id'] ?>" <?= (string) old('supplier_id') === (string) $s['id'] ? 'selected' : '' ?>><?= esc($s['nama_supplier']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required value="<?= esc(old('tanggal', date('Y-m-d'))) ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Catatan <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="catatan" class="form-control" maxlength="255" value="<?= esc(old('catatan')) ?>">
                </div>
            </div>

            <hr>
            <h6 class="fw-bold">Obat yang Dibeli</h6>
            <div id="baris-beli">
                <div class="row g-2 mb-2 baris-obat">
                    <div class="col-md-5">
                        <select name="obat_id[]" class="form-select pilih-obat" required>
                            <option value="">-- Pilih obat --</option>
                            <?php foreach ($obat as $o): ?>
                                <option value="<?= $o['id'] ?>" data-harga="<?= (float) $o['harga_beli'] ?>"><?= esc($o['nama_obat']) ?> (stok <?= (int) $o['stok'] ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" value="1" placeholder="Jumlah"></div>
                    <div class="col-md-3"><input type="number" name="harga_beli[]" class="form-control input-harga" min="0" step="any" placeholder="Harga beli"></div>
                    <div class="col-md-2"><button type="button" class="btn btn-danger w-100 hapus-baris"><i class="bi bi-trash"></i></button></div>
                </div>
            </div>
            <button type="button" id="tambah-baris" class="btn btn-outline-secondary btn-sm mb-3">+ Tambah Obat</button>

            <div class="row g-3 mb-3">
                <div class="col-md-4 ms-auto">
                    <label class="form-label">Estimasi Total Pembelian</label>
                    <input type="text" id="total-beli" class="form-control fw-bold text-success" value="Rp 0" readonly>
                </div>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Pembelian</button>
            <a href="<?= base_url('pembelian') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
const wadah = document.getElementById('baris-beli');

function hitungTotalBeli() {
    let total = 0;
    wadah.querySelectorAll('.baris-obat').forEach(function (baris) {
        const jumlah = parseInt(baris.querySelector('.input-jumlah').value, 10) || 0;
        const harga  = parseFloat(baris.querySelector('.input-harga').value) || 0;
        total += jumlah * harga;
    });
    document.getElementById('total-beli').value = 'Rp ' + total.toLocaleString('id-ID');
}

// Saat obat dipilih, harga beli terakhir diisikan otomatis (boleh diubah)
wadah.addEventListener('change', function (e) {
    if (e.target.classList.contains('pilih-obat')) {
        const harga = e.target.selectedOptions[0].dataset.harga || '';
        e.target.closest('.baris-obat').querySelector('.input-harga').value = harga;
    }
    hitungTotalBeli();
});
wadah.addEventListener('input', hitungTotalBeli);

wadah.addEventListener('click', function (e) {
    const tombol = e.target.closest('.hapus-baris');
    if (tombol && wadah.querySelectorAll('.baris-obat').length > 1) {
        tombol.closest('.baris-obat').remove();
        hitungTotalBeli();
    }
});

document.getElementById('tambah-baris').addEventListener('click', function () {
    const baru = wadah.querySelector('.baris-obat').cloneNode(true);
    baru.querySelector('select').value = '';
    baru.querySelector('.input-jumlah').value = 1;
    baru.querySelector('.input-harga').value = '';
    wadah.appendChild(baru);
});
</script>
<?= $this->endSection() ?>
