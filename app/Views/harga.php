<?php if(session()->getFlashdata('pesan')): ?>
<!-- cek apakah ada pesan dari controller (flashdata) -->
<div class="alert alert-success">
    <!-- tampilkan pesan sukses -->
    <?= session()->getFlashdata('pesan'); ?>
</div>
<?php endif; ?>

<?php include 'template/header.php'; ?>
<!-- memanggil file header (navbar + session login) -->

<div class="container">
<br><br><br>
<!-- memberi jarak atas -->

<div class="col-md-5 col-md-offset-3">
<!-- membuat posisi form di tengah (bootstrap grid) -->

<div class="panel">

<div class="panel-heading">
    <h4>Pengaturan Harga Laundry</h4>
    <!-- judul halaman -->
</div>

<div class="panel-body">

<form method="post" action="<?= base_url('pengaturan/updateHarga') ?>">
<!-- form untuk update harga -->
<!-- data dikirim ke controller Pengaturan method updateHarga -->

<div class="form-group">
<label>Harga Per Kilo</label>
<!-- label input -->

<input type="number" name="harga" class="form-control" value="<?= $harga['harga_per_kilo']; ?>">
<!-- input harga -->
<!-- value diisi dari database (harga saat ini) -->
</div>

<br>

<input type="submit" class="btn btn-primary" value="Ubah Harga">
<!-- tombol untuk submit form -->

</form>

</div>
</div>
</div>
</div>

</body>
</html>