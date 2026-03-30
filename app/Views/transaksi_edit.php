<?php include 'template/header.php'; ?> <!-- memanggil header (navbar + session login check) -->

<div class="container">
<br><br><br>

<div class="col-md-6 col-md-offset-3"> <!-- membuat form di tengah -->
<div class="panel">

<div class="panel-heading">
    <h4>Edit Transaksi</h4> <!-- judul halaman -->
</div>

<div class="panel-body">

<form method="post" action="<?= base_url('transaksi/update') ?>"> <!-- form dikirim ke controller Transaksi::update -->

<input type="hidden" name="id" value="<?= $transaksi['transaksi_id']; ?>"> <!-- id transaksi disimpan (tidak terlihat) -->

<div class="form-group">
<label>Pelanggan</label>
<select name="pelanggan" class="form-control"> <!-- dropdown pilih pelanggan -->
<?php foreach($pelanggan as $p): ?> <!-- looping semua data pelanggan -->
<option value="<?= $p['pelanggan_id']; ?>" <?= ($p['pelanggan_id']==$transaksi['pelanggan_id'])?'selected':'' ?>>
<?= $p['pelanggan_nama']; ?> <!-- tampil nama pelanggan -->
</option>
<?php endforeach; ?>
</select>
</div>

<div class="form-group">
<label>Berat</label>
<input type="number" name="berat" class="form-control" value="<?= $transaksi['transaksi_berat']; ?>"> <!-- berat cucian -->
</div>

<div class="form-group">
<label>Tanggal Selesai</label>
<input type="date" name="tgl_selesai" class="form-control" value="<?= $transaksi['transaksi_tgl_selesai']; ?>"> <!-- tanggal selesai -->
</div>

<div class="form-group">
<label>Status</label>
<select name="status" class="form-control"> <!-- status cucian -->
<option value="0" <?= $transaksi['transaksi_status']==0?'selected':'' ?>>PROSES</option>
<option value="1" <?= $transaksi['transaksi_status']==1?'selected':'' ?>>DICUCI</option>
<option value="2" <?= $transaksi['transaksi_status']==2?'selected':'' ?>>SELESAI</option>
</select>
</div>

<br>

<table class="table table-bordered">
<tr>
<th>Jenis Pakaian</th>
<th>Jumlah</th>
</tr>

<?php foreach($pakaian as $p): ?> <!-- menampilkan data pakaian yang sudah ada -->
<tr>
<td><input type="text" name="pakaian_jenis[]" value="<?= $p['pakaian_jenis']; ?>" class="form-control"></td>
<td><input type="number" name="pakaian_jumlah[]" value="<?= $p['pakaian_jumlah']; ?>" class="form-control"></td>
</tr>
<?php endforeach; ?>

<?php for($i=0;$i<3;$i++): ?> <!-- tambahan input kosong untuk tambah data baru -->
<tr>
<td><input type="text" name="pakaian_jenis[]" class="form-control"></td>
<td><input type="number" name="pakaian_jumlah[]" class="form-control"></td>
</tr>
<?php endfor; ?>

</table>

<input type="submit" class="btn btn-primary" value="Update"> <!-- tombol simpan perubahan -->

</form>

</div>
</div>
</div>
</div>

</body>
</html>