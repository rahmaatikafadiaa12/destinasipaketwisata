<?php
$id = $_GET['id'] ?? null;
$editing = false;
$data = [
'nama' => '',
'telp' => '',
'tanggal' => '',
'waktu' => 1,
'peserta' => 1,
'layanan' => []
];
if ($id) {
$editing = true;
$detail = Pemesanan::getDetail($conn, $id);
if ($detail) {
$data['nama'] = $detail['user_nama'];
$data['telp'] = $detail['user_telp'];
$data['tanggal'] = date('Y-m-d'); // kamu bisa sesuaikan
$data['waktu'] = $detail['waktu_perjalanan'];
$data['peserta'] = $detail['jumlah_peserta'];
$data['layanan'] = array_map(fn($l) => $l['nama'],
$detail['layanan']);
}
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Form Pemesanan Paket Wisata</title>
<link rel="stylesheet" href="./styles/style.css">
<link rel="stylesheet" href="./styles/form-style.css">
</head>
<body>
<header>
<nav class="site-nav">
<ul class="nav-list">
<li><a href="./index.html">BERANDA</a></li>
<li><a href="./index.php">DAFTAR PAKET WISATA</a></li>
<li><a href="./pesanan.php">MODIFIKASI PESANAN</a></li>
</ul>
</nav>
</header>
<div class="container">
<h2>Form Pemesanan Paket Wisata</h2>
<form action="simpan_pesanan.php" method="post">
<?php if ($editing): ?>
<input type="hidden" name="edit_id" value="<?= $id ?>">
<?php endif; ?>
<p><label>Nama Pemesan:</label>
<input type="text" name="nama_pemesan" required value="<?=
htmlspecialchars($data['nama']) ?>"></p>
<p><label>Nomor HP/Telp:</label>
<input type="text" name="nomor_hp" required value="<?=
htmlspecialchars($data['telp']) ?>"></p>
<p><label>Tanggal Pesan:</label>
<input type="date" name="tanggal_pesan" required value="<?=
$data['tanggal'] ?>"></p>
<p><label>Waktu Pelaksanaan Perjalanan:</label>
<input type="number" name="waktu_pelaksanaan" min="1" required
value="<?= $data['waktu'] ?>"></p>
<p><label>Pelayanan Paket Perjalanan:</label>
<div class="checkbox-group">
<label><input type="checkbox" name="layanan[]"
value="penginapan" <?= in_array('penginapan', $data['layanan']) ?
'checked' : '' ?>> Penginapan (Rp 1.000.000)</label>
<label><input type="checkbox" name="layanan[]"
value="transportasi" <?= in_array('transportasi', $data['layanan'])
? 'checked' : '' ?>> Transportasi (Rp 1.200.000)</label>
<label><input type="checkbox" name="layanan[]" value="makan" <?=
in_array('makan', $data['layanan']) ? 'checked' : '' ?>>
Servis/Makan (Rp 500.000)</label>
</div></p>
<p><label>Jumlah Peserta:</label>
<input type="number" name="jumlah_peserta" required value="<?=
$data['peserta'] ?>"></p>
<p><label>Harga Paket Perjalanan:</label>
<input type="text" name="harga_paket" class="read-only"
readonly></p>
<p><label>Jumlah Tagihan:</label>
<input type="text" name="jumlah_tagihan" class="read-only"
readonly></p>
<div class="button-group">
<button type="submit" class="simpan"><?= $editing ? 'Perbarui' :
'Simpan' ?></button>
<button type="button" class="hitung">Hitung</button>
<button type="reset" class="reset">Reset</button>
</div>
</form>
</div>
<script>
const form = document.querySelector("form");
const btnSimpan = document.querySelector(".simpan");
const btnHitung = document.querySelector(".hitung");
const hargaField = document.querySelector('[name="harga_paket"]');
const tagihanField =
document.querySelector('[name="jumlah_tagihan"]');
const hargaLayanan = {
penginapan: 1000000,
transportasi: 1200000,
makan: 500000
};
function ambilDataForm() {
return {
nama:
document.querySelector('[name="nama_pemesan"]').value.trim(),
nomor: document.querySelector('[name="nomor_hp"]').value.trim(),
tanggal: document.querySelector('[name="tanggal_pesan"]').value,
waktu:
parseInt(document.querySelector('[name="waktu_pelaksanaan"]').value)
,
peserta:
parseInt(document.querySelector('[name="jumlah_peserta"]').value),
layanan:
[...document.querySelectorAll('input[name="layanan[]"]:checked')].ma
p(cb => cb.value)
};
}
function hitungHargaPaket(layananDipilih) {
return layananDipilih.reduce((total, key) => total +
(hargaLayanan[key] || 0), 0);
}
function hitungTagihan() {
const { waktu, peserta, layanan } = ambilDataForm();
if (!waktu || !peserta || layanan.length === 0) {
alert("Isi waktu, jumlah peserta, dan pilih layanan terlebih
dahulu.");
return;
}
const hargaPaket = hitungHargaPaket(layanan);
const totalTagihan = waktu * peserta * hargaPaket;
hargaField.value = hargaPaket.toLocaleString("id-ID");
tagihanField.value = totalTagihan.toLocaleString("id-ID");
}
btnHitung.addEventListener("click", function () {
hitungTagihan(); // hanya hitung
});
form.addEventListener("submit", function (e) {
const { nama, nomor, tanggal, waktu, peserta, layanan } =
ambilDataForm();
if (!nama || !nomor || !tanggal || !waktu || !peserta ||
layanan.length === 0) {
alert("Lengkapi semua data sebelum menyimpan!");
e.preventDefault();
return;
}
// Hitung otomatis sebelum submit
const hargaPaket = hitungHargaPaket(layanan);
const totalTagihan = waktu * peserta * hargaPaket;
hargaField.value = hargaPaket.toLocaleString("id-ID");
tagihanField.value = totalTagihan.toLocaleString("id-ID");
// form disubmit otomatis setelah hitung
});
</script>
</body>
</html>
