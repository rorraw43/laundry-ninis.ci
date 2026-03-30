<?php include 'template/header.php'; ?>
<!-- memanggil header (navbar + cek login) -->

<div class="container">
<br><br><br>
<!-- memberi jarak atas -->

<div class="col-md-5 col-md-offset-3">
<!-- membuat form berada di tengah -->

<div class="panel">

<div class="panel-heading">
    <h4>Tambah Pelanggan Baru</h4>
    <!-- judul halaman -->
</div>

<div class="panel-body">

<form method="post" action="<?= base_url('pelanggan/simpan') ?>">
<!-- form untuk menambah data pelanggan -->
<!-- data dikirim ke controller Pelanggan::simpan -->

<div class="form-group">
    <label>Nama</label>
    <!-- label nama -->

    <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama">
    <!-- input nama pelanggan -->
</div>

<div class="form-group">
    <label>No.HP</label>
    <!-- label nomor HP -->

    <input type="number" name="hp" class="form-control" placeholder="Masukkan No.HP">
    <!-- input nomor HP pelanggan -->
</div>

<div class="form-group">
    <label>Alamat</label>
    <!-- label alamat -->

    <input type="text" name="alamat" class="form-control" placeholder="Masukan Alamat">
    <!-- input alamat pelanggan -->
</div>

<br>

<input type="submit" class="btn btn-primary" value="Simpan">
<!-- tombol untuk menyimpan data -->

</form>

</div>
</div>
</div>
</div>

</body>
</html>
