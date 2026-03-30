<!DOCTYPE html> 
<html>
<head>
    <title>Sistem Informasi Laundry</title>

    <!-- load CSS Bootstrap dari folder assets -->
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.css') ?>">

    <!-- load jQuery (wajib untuk Bootstrap JS) -->
    <script src="<?= base_url('assets/js/jquery.js') ?>"></script>

    <!-- load JS Bootstrap (untuk navbar, dropdown, dll) -->
    <script src="<?= base_url('assets/js/bootstrap.js') ?>"></script>

</head>
<body style="background: #f0f0f0"> <!-- background halaman abu-abu -->

<?php
// ambil session (data login user)
$session = session();

// cek apakah user sudah login atau belum
if ($session->get('status') != "login") {
    // jika belum login, redirect ke halaman login
    header("Location: " . base_url('login?pesan=belum_login'));
    exit; // hentikan eksekusi
}
?>

<!-- NAVBAR (menu atas) -->
<nav class="navbar navbar-inverse" style="border-radius: 0px;">
<div class="container-fluid">

<!-- bagian kiri navbar (judul/logo) -->
<div class="navbar-header">
    <!-- klik logo akan menuju dashboard -->
    <a class="navbar-brand" href="<?= base_url('dashboard') ?>">Laundry</a>
</div>

<!-- MENU UTAMA -->
<ul class="nav navbar-nav">

    <!-- menu dashboard -->
    <li class="active">
        <a href="<?= base_url('dashboard') ?>">
            <i class="glyphicon glyphicon-home"></i> Dashboard
        </a>
    </li>

    <!-- menu pelanggan -->
    <li>
        <a href="<?= base_url('pelanggan') ?>">
            <i class="glyphicon glyphicon-user"></i> Pelanggan
        </a>
    </li>

    <!-- menu transaksi -->
    <li>
        <a href="<?= base_url('transaksi') ?>">
            <i class="glyphicon glyphicon-random"></i>  Transaksi
        </a>
    </li>

    <!-- menu laporan -->
    <li>
        <a href="<?= base_url('laporan') ?>">
            <i class="glyphicon glyphicon-list-alt"></i>Laporan
        </a>
    </li>

    <!-- menu dropdown pengaturan -->
    <li class="dropdown">

        <!-- tombol dropdown -->
        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false">
            <i class="glyphicon glyphicon-wrench"></i>Pengaturan
            <span class="caret"></span> <!-- icon panah dropdown -->
        </a>

        <!-- isi dropdown -->
        <ul class="dropdown-menu">

            <!-- pengaturan harga -->
            <li>
                <a href="<?= base_url('pengaturan/harga') ?>">
                    <i class="glyphicon glyphicon-usd"></i>Pengaturan Harga
                </a>
            </li>

            <!-- ganti password -->
            <li>
                <a href="<?= base_url('pengaturan/password') ?>">
                    <i class="glyphicon glyphicon-lock"></i>Ganti Password
                </a>
            </li>

        </ul>
    </li>

    <!-- logout -->
    <li>
        <a href="<?= base_url('logout') ?>">
            <i class="glyphicon glyphicon-log-out"></i>Log Out
        </a>
    </li>
</ul>

<!-- bagian kanan navbar -->
<ul class="nav navbar-nav navbar-right">
    <li>
        <!-- tampilkan username yang sedang login -->
        <p>Halo, <b><?= $session->get('username'); ?></b></p>
    </li>
</ul>

</div>
</nav>