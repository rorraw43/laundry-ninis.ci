<?php include 'template/header.php'; ?>
<!-- memanggil header (navbar + cek login) -->

<div class="container">
<br><br><br>
<!-- memberi jarak atas -->

<div class="col-md-5 col-md-offset-3">
<!-- membuat form berada di tengah -->

<div class="panel">

<div class="panel-heading">
    <h4>Ganti Password</h4>
    <!-- judul halaman -->
</div>

<div class="panel-body">

<?php if(session()->getFlashdata('pesan')): ?>
<div class="alert alert-success">
    <?= session()->getFlashdata('pesan'); ?>
</div>
<?php endif; ?>
<!-- menampilkan notifikasi jika password berhasil diubah -->
<!-- pesan dikirim dari controller menggunakan flashdata -->

<form method="post" action="<?= base_url('pengaturan/updatePassword') ?>">
<!-- form untuk mengganti password -->
<!-- data dikirim ke controller Pengaturan::updatePassword -->

<div class="form-group">
<label>Password Baru</label>
<!-- label input -->

<input type="password" name="password_baru" class="form-control" required>
<!-- input password baru -->
<!-- type password agar tidak terlihat saat diketik -->
<!-- required artinya wajib diisi -->
</div>

<br>

<input type="submit" class="btn btn-primary" value="Ubah Password">
<!-- tombol submit -->

</form>

</div>
</div>
</div>
</div>

</body>
</html>