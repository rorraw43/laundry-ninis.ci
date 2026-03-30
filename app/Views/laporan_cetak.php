<!DOCTYPE html>
<html>
<head>
<title>Cetak Laporan</title>
<!-- judul halaman saat dicetak -->

<link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
<!-- memanggil CSS bootstrap untuk styling tabel -->
</head>

<body>

<div class="container">
<!-- container bootstrap agar tampilan rapi -->

<h4 class="text-center">
Data Laporan Laundry Dari <b><?= $dari ?></b> Sampai <b><?= $sampai ?></b>
</h4>
<!-- menampilkan judul laporan berdasarkan tanggal filter (dari controller) -->

<br>

<table class="table table-bordered">
<!-- tabel untuk menampilkan data laporan -->

<tr>
<th>No</th>
<th>Pelanggan</th>
<th>Tanggal</th>
<th>Invoice</th>
<th>Harga</th>
<th>Berat</th>
<th>Selesai</th>
<th>Status</th>
</tr>

<?php $no=1; foreach($transaksi as $d): ?>
<!-- looping data transaksi yang dikirim dari controller -->

<tr>
<td><?= $no++; ?></td>
<!-- nomor urut -->

<td><?= $d['pelanggan_nama']; ?></td>
<!-- nama pelanggan -->

<td><?= $d['transaksi_tgl']; ?></td>
<!-- tanggal transaksi -->

<td>INVOICE-<?= $d['transaksi_id']; ?></td>
<!-- format nomor invoice -->

<td><?= $d['transaksi_harga']; ?></td>
<!-- harga transaksi -->

<td><?= $d['transaksi_berat']; ?></td>
<!-- berat cucian -->

<td><?= $d['transaksi_tgl_selesai']; ?></td>
<!-- tanggal selesai -->

<td>
    <?php if ($d['transaksi_status']==0): ?>
    <span class="label label-warning">PROSES</span>
    <!-- status 0 = masih proses -->
    
    <?php elseif ($d['transaksi_status']==1): ?>
    <span class="label label-info">DICUCI</span>
    <!-- status 1 = sedang dicuci -->
    
    <?php else: ?>
    <span class="label label-success">SELESAI</span>
    <!-- status 2 = sudah selesai -->
    
    <?php endif; ?>
</td>
</tr>

<?php endforeach; ?>
<!-- akhir looping -->

</table>

<p class="text-center"><i>"Terima Kasih Atas Kepercayaan Anda"</i></p>
<!-- pesan penutup -->

</div>

<script>
window.print();
</script>
<!-- otomatis membuka dialog print saat halaman dibuka -->

</body>
</html>