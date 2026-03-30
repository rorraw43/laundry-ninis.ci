<?php include 'template/header.php'; ?>
<!-- memanggil header (navbar + cek login) -->

<div class="container">
<!-- container utama -->

<div class="panel">
<div class="panel-heading">
    <h4>Filter Laporan</h4>
    <!-- judul bagian filter -->
</div>

<div class="panel-body">

<form method="get" action="<?= base_url('laporan') ?>">
<!-- form menggunakan method GET -->
<!-- data dikirim ke halaman laporan (controller Laporan::index) -->

<table class="table table-bordered">
<tr>
<th>Dari</th>
<th>Sampai</th>
<th></th>
</tr>

<tr>
<td><input type="date" name="tgl_dari" class="form-control"></td>
<!-- input tanggal mulai -->

<td><input type="date" name="tgl_sampai" class="form-control"></td>
<!-- input tanggal akhir -->

<td><input type="submit" class="btn btn-primary" value="Filter"></td>
<!-- tombol untuk melakukan filter -->
</tr>

</table>
</form>

</div>
</div>

<?php if ($tgl_dari && $tgl_sampai): ?>
<!-- cek apakah user sudah memilih tanggal -->
<!-- jika iya, maka tampilkan data -->

<div class="panel">
<div class="panel-heading">
    <h4>Data dari <b><?= $tgl_dari ?></b> sampai <b><?= $tgl_sampai ?></b></h4>
    <!-- menampilkan periode laporan -->
</div>

<div class="panel-body">

<a target="_blank" href="<?= base_url('laporan/cetak?dari='.$tgl_dari.'&sampai='.$tgl_sampai) ?>" class="btn btn-primary">
    Cetak
</a>
<!-- tombol cetak -->
<!-- membuka halaman laporan_cetak di tab baru -->

<br><br>

<table class="table table-bordered table-striped">
<!-- tabel data laporan -->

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
<!-- looping data transaksi dari controller -->

<tr>
<td><?= $no++; ?></td>
<!-- nomor urut -->

<td><?= $d['pelanggan_nama']; ?></td>
<!-- nama pelanggan -->

<td><?= $d['transaksi_tgl']; ?></td>
<!-- tanggal transaksi -->

<td>INVOICE-<?= $d['transaksi_id']; ?></td>
<!-- format invoice -->

<td><?= $d['transaksi_harga']; ?></td>
<!-- harga -->

<td><?= $d['transaksi_berat']; ?></td>
<!-- berat -->

<td><?= $d['transaksi_tgl_selesai']; ?></td>
<!-- tanggal selesai -->

<td>
    <?php if ($d['transaksi_status']==0): ?>
    <span class="label label-warning">PROSES</span>
    <!-- status 0 = proses -->

    <?php elseif ($d['transaksi_status']==1): ?>
    <span class="label label-info">DICUCI</span>
    <!-- status 1 = dicuci -->

    <?php else: ?>
    <span class="label label-success">SELESAI</span>
    <!-- status 2 = selesai -->

    <?php endif; ?>
</td>
</tr>

<?php endforeach; ?>
<!-- akhir looping -->

</table>

</div>
</div>

<?php endif; ?>
<!-- jika belum pilih tanggal, data tidak ditampilkan -->

</div>

</body>
</html>