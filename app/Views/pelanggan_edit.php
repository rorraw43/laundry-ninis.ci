<?php include 'template/header.php'; ?>
<!-- memanggil header (navbar + cek login) -->

<div class="container">
<br><br><br>
<!-- memberi jarak atas -->

<div class="col-md-5 col-md-offset-3">
<!-- membuat form berada di tengah -->

<div class="panel">

<div class="panel-heading">
    <h4>EDIT Pelanggan</h4>
    <!-- judul halaman -->
</div>

<div class="panel-body">

<form method="post" action="<?= base_url('pelanggan/update') ?>">
<!-- form untuk update data pelanggan -->
<!-- data dikirim ke controller Pelanggan::update -->

<input type="hidden" name="id" value="<?= $pelanggan['pelanggan_id']; ?>">
<!-- input hidden untuk menyimpan ID pelanggan -->
<!-- ID ini digunakan untuk menentukan data mana yang diupdate -->

<div class="form-group">
    <label>Nama</label>
    <!-- label nama -->

    <input type="text" name="nama" class="form-control" value="<?= $pelanggan['pelanggan_nama']; ?>">
    <!-- input nama -->
    <!-- value diisi dari data database -->
</div>

<div class="form-group">
    <label>No.HP</label>
    <!-- label nomor HP -->

    <input type="number" name="hp" class="form-control" value="<?= $pelanggan['pelanggan_hp']; ?>">
    <!-- input nomor HP -->
</div>

<div class="form-group">
    <label>Alamat</label>
    <!-- label alamat -->

    <input type="text" name="alamat" class="form-control" value="<?= $pelanggan['pelanggan_alamat']; ?>">
    <!-- input alamat -->
</div>

<br>

<input type="submit" class="btn btn-primary" value="Simpan">
<!-- tombol untuk menyimpan perubahan -->

</form>

</div>
</div>
</div>
</div>

</body>
</html>