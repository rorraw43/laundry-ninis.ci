<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <!-- encoding karakter -->

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- agar tampilan responsive di HP -->

    <title>Sistem Informasi Laundry</title>
    <!-- judul halaman -->

    <!-- UBAH INI SAJA -->
    <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/bootstrap.css') ?>">
    <!-- memanggil file CSS bootstrap -->

    <script type="text/javascript" src="<?= base_url('assets/js/jquery.js') ?>"></script>
    <!-- memanggil jquery -->

    <script type="text/javascript" src="<?= base_url('assets/js/bootstrap.js') ?>"></script>
    <!-- memanggil javascript bootstrap -->

</head>

<body style="background: #f0f0f0;">
<!-- background halaman -->

<br><br><br>
<!-- jarak atas -->

<center>
    <h2>SISTEM INFORMASI LAUNDRY <br> REKAYASA PERANGKAT LUNAK SMKN 3 KENDAL</h2>
    <!-- judul aplikasi -->
</center>

<br><br>

<div class="container">
<div class="col-md-4 col-md-offset-4">
<!-- membuat form login berada di tengah -->

<?php
if (isset($_GET['pesan'])){
    // cek apakah ada parameter pesan di URL

    if($_GET['pesan'] == "gagal"){
        echo "<div class='alert alert-danger'>login gagal! username atau password salah!</div>";
        // jika login gagal
    }elseif($_GET['pesan'] == "logout"){
        echo "<div class='alert alert-danger'>Anda telah berhasil logout!</div>";
        // jika user logout
    }elseif($_GET['pesan'] == "belum_login"){
        echo "<div class='alert alert-danger'>Anda harus login untuk mengakses halaman admin!</div>";
        // jika user belum login tapi akses halaman lain
    }
}
?>

<?php if(isset($_GET['pesan']) && $_GET['pesan']=='logout'): ?>
<div class="alert alert-success">
    Anda berhasil logout!
</div>
<?php endif; ?>
<!-- menampilkan notifikasi logout (versi sukses) -->

<!-- UBAH ACTION -->
<form method="post" action="<?= base_url('login/proses') ?>">
<!-- form login -->
<!-- data dikirim ke controller Login::proses -->

<div class="panel">
<br>

<div class="panel-body">

<div class="form-group">
<label> username </label>
<!-- label username -->

<input type="text" name="username" class="form-control">
<!-- input username -->
</div>

<div class="form-group">
<label> password </label>
<!-- label password -->

<input type="password" name="password" class="form-control">
<!-- input password -->
</div>

<input type="submit" value="Log in" class="btn btn-primary">
<!-- tombol login -->

</div>

<br>
</div>
</form>

</div>
</div>

</body>
</html>