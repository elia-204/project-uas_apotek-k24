<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>
<div class="card shadow-sm" style="max-width: 980px;">
    <div class="card-header"><h5 class="mb-0"><i class="bi bi-cart-plus"></i> Transaksi Penjualan</h5></div>
    <div class="card-body">
        <form action="<?= base_url('penjualan/store') ?>" method="post">
            <?= csrf_field() ?>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Pelanggan <small class="text-muted">(opsional)</small></label>
                    <input type="text" name="nama_pelanggan" class="form-control" maxlength="100" value="<?= esc(old('nama_pelanggan')) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Nomor Resep Dokter <small class="text-muted">(wajib untuk obat golongan keras)</small></label>
                    <input type="text" name="no_resep" id="no-resep" class="form-control" maxlength="50" value="<?= esc(old('no_resep')) ?>">
                </div>
            </div>

            <hr>
            <h6 class="fw-bold">Obat yang Dijual</h6>
            <div id="baris-jual">
                <div class="row g-2 mb-2 baris-obat">
                    <div class="col-md-8">
                        <select name="obat_id[]" class="form-select pilih-obat" required>
                            <option value="">-- Pilih obat --</option>
                            <?php foreach ($obat as $o): ?>
                                <option value="<?= $o['id'] ?>" data-harga="<?= (float) $o['harga_jual'] ?>" data-stok="<?= (int) $o['stok'] ?>" data-golongan="<?= esc($o['golongan']) ?>">
                                    <?= esc($o['nama_obat']) ?> - <?= rupiah($o['harga_jual']) ?> (stok <?= (int) $o['stok'] ?>)<?= $o['golongan'] === 'keras' ? ' [RESEP]' : '' ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2"><input type="number" name="jumlah[]" class="form-control input-jumlah" min="1" max="999" value="1"></div>
                    <div class="col-md-2"><button type="button" class="btn btn-danger w-100 hapus-baris"><i class="bi bi-trash"></i></button></div>
                </div>
            </div>
            <button type="button" id="tambah-baris" class="btn btn-outline-secondary btn-sm mb-2">+ Tambah Obat</button>
            <div id="info-resep" class="alert alert-warning py-2 d-none"><i class="bi bi-exclamation-triangle"></i> Terdapat obat golongan keras: isi nomor resep dokter.</div>

            <div class="row g-3 mt-1 mb-3">
                <div class="col-md-3">
                    <label class="form-label">Total Belanja</label>
                    <input type="text" id="total-jual" class="form-control fw-bold text-success" value="Rp 0" readonly>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Metode Bayar</label>
                    <select name="metode" class="form-select" required>
                        <?php foreach (['cash' => 'Tunai', 'qris' => 'QRIS', 'debit' => 'Debit'] as $v => $l): ?>
                            <option value="<?= $v ?>" <?= old('metode', 'cash') === $v ? 'selected' : '' ?>><?= $l ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Uang Diterima (Rp)</label>
                    <input type="number" name="jumlah_bayar" id="jumlah-bayar" class="form-control" min="0" step="any" required value="<?= esc(old('jumlah_bayar')) ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kembalian</label>
                    <input type="text" id="kembalian" class="form-control fw-bold" value="Rp 0" readonly>
                </div>
            </div>
            <button type="submit" class="btn btn-success"><i class="bi bi-check-circle"></i> Simpan &amp; Cetak Struk</button>
            <a href="<?= base_url('penjualan') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>

<script>
const wadahJual = document.getElementById('baris-jual');
let totalJual = 0;

function hitungTotalJual() {
    totalJual = 0;
    let adaKeras = false;
    wadahJual.querySelectorAll('.baris-obat').forEach(function (baris) {
        const opt    = baris.querySelector('.pilih-obat').selectedOptions[0];
        const harga  = opt && opt.dataset.harga ? parseFloat(opt.dataset.harga) : 0;
        const jumlah = parseInt(baris.querySelector('.input-jumlah').value, 10) || 0;
        totalJual += harga * jumlah;
        if (opt && opt.dataset.golongan === 'keras') { adaKeras = true; }
    });
    document.getElementById('total-jual').value = 'Rp ' + totalJual.toLocaleString('id-ID');
    document.getElementById('info-resep').classList.toggle('d-none', !adaKeras);
    hitungKembalian();
}

function hitungKembalian() {
    const bayar = parseFloat(document.getElementById('jumlah-bayar').value) || 0;
    const selisih = bayar - totalJual;
    const el = document.getElementById('kembalian');
    el.value = selisih >= 0 ? 'Rp ' + selisih.toLocaleString('id-ID') : 'Kurang Rp ' + Math.abs(selisih).toLocaleString('id-ID');
    el.classList.toggle('text-danger', selisih < 0);
    el.classList.toggle('text-success', selisih >= 0);
}

wadahJual.addEventListener('change', hitungTotalJual);
wadahJual.addEventListener('input', hitungTotalJual);
document.getElementById('jumlah-bayar').addEventListener('input', hitungKembalian);

wadahJual.addEventListener('click', function (e) {
    const tombol = e.target.closest('.hapus-baris');
    if (tombol && wadahJual.querySelectorAll('.baris-obat').length > 1) {
        tombol.closest('.baris-obat').remove();
        hitungTotalJual();
    }
});

document.getElementById('tambah-baris').addEventListener('click', function () {
    const baru = wadahJual.querySelector('.baris-obat').cloneNode(true);
    baru.querySelector('select').value = '';
    baru.querySelector('.input-jumlah').value = 1;
    wadahJual.appendChild(baru);
});
</script>
<?= $this->endSection() ?>
