<?php include 'template/header.php'; ?> <!-- memanggil header (navbar + cek login) -->

<div class="container">
<div class="panel">

<div class="panel-heading">
    <h4>Tambah Transaksi Baru</h4> <!-- judul halaman -->
</div>

<div class="panel-body">

<form method="post" action="<?= base_url('transaksi/simpan') ?>"> <!-- form dikirim ke controller Transaksi::simpan -->

<div class="form-group">
<label>Pelanggan</label>
<select name="pelanggan" class="form-control"> <!-- dropdown pilih pelanggan -->
<option value="">- Pilih -</option> <!-- default pilihan -->

<?php foreach($pelanggan as $p): ?> <!-- looping data pelanggan -->
<option value="<?= $p['pelanggan_id']; ?>"><?= $p['pelanggan_nama']; ?></option> <!-- tampil nama pelanggan -->
<?php endforeach; ?>

</select>
</div>

<div class="form-group">
<label>Berat</label>
<input type="number" name="berat" class="form-control"> <!-- input berat cucian -->
</div>

<div class="form-group">
<label>Tanggal Selesai</label>
<input type="date" name="tgl_selesai" class="form-control"> <!-- input tanggal selesai -->
</div>

<table class="table table-bordered">
<tr>
<th>Jenis</th>
<th>Jumlah</th>
</tr>

<?php for($i=0;$i<5;$i++): ?> <!-- membuat 5 baris input pakaian -->
<tr>
<td><input type="text" name="jenis_pakaian[]" class="form-control"></td> <!-- jenis pakaian (array) -->
<td><input type="number" name="jumlah_pakaian[]" class="form-control"></td> <!-- jumlah pakaian (array) -->
</tr>
<?php endfor; ?>

</table>

<input type="submit" class="btn btn-primary" value="Simpan"> <!-- tombol simpan -->

</form>

</div>
</div>
</div>

</body>
</html>