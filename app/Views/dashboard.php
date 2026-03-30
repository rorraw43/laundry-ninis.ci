<?php include 'template/header.php'; ?> 
<!-- memanggil header (navbar + session login + css/js) -->

<div class="container"> <!-- pembungkus utama -->

<!-- NOTIFIKASI WELCOME -->
<div class="alert alert-info text-center">
    <h4><b>Selamat Datang!</b> Sistem Informasi Laundry</h4>
</div>

<!-- PANEL DASHBOARD -->
<div class="panel">
<div class="panel-heading">
    <h4>Dashboard</h4>
</div>

<div class="panel-body">
<div class="row"> <!-- grid bootstrap -->

<!-- BOX 1 (Jumlah Pelanggan) -->
<div class="col-md-3"> <!-- lebar 1/4 layar -->
<div class="panel panel-primary"> <!-- warna biru -->
<div class="panel-heading">
<div class="row">
<div class="col-xs-3">
<!-- icon user -->
<i class="glyphicon glyphicon-user" style="font-size:40px;"></i>
</div>
<div class="col-xs-9 text-right">
<!-- tampilkan jumlah pelanggan dari controller -->
<div style="font-size:30px;"><?= $jumlah_pelanggan ?></div>
<div>Jumlah Pelanggan</div>
</div>
</div>
</div>
</div>
</div>

<!-- BOX 2 (Cucian Diproses) -->
<div class="col-md-3">
<div class="panel panel-warning"> <!-- warna kuning -->
<div class="panel-heading">
<div class="row">
<div class="col-xs-3">
<i class="glyphicon glyphicon-retweet" style="font-size:40px;"></i>
</div>
<div class="col-xs-9 text-right">
<!-- data dari controller -->
<div style="font-size:30px;"><?= $proses ?></div>
<div>Jumlah Cucian Diproses</div>
</div>
</div>
</div>
</div>
</div>

<!-- BOX 3 (Cucian Dicuci) -->
<div class="col-md-3">
<div class="panel panel-info"> <!-- warna biru muda -->
<div class="panel-heading">
<div class="row">
<div class="col-xs-3">
<i class="glyphicon glyphicon-info-sign" style="font-size:40px;"></i>
</div>
<div class="col-xs-9 text-right">
<div style="font-size:30px;"><?= $siap ?></div>
<div>Jumlah Cucian Di Cuci</div>
</div>
</div>
</div>
</div>
</div>

<!-- BOX 4 (Cucian Selesai) -->
<div class="col-md-3">
<div class="panel panel-success"> <!-- warna hijau -->
<div class="panel-heading">
<div class="row">
<div class="col-xs-3">
<i class="glyphicon glyphicon-ok-circle" style="font-size:40px;"></i>
</div>
<div class="col-xs-9 text-right">
<div style="font-size:30px;"><?= $selesai ?></div>
<div>Jumlah Cucian Selesai</div>
</div>
</div>
</div>
</div>
</div>

</div> <!-- end row -->
</div> <!-- end panel-body -->
</div> <!-- end panel -->

<!-- RIWAYAT TRANSAKSI -->
<div class="panel">
<div class="panel-heading">
    <h4>Riwayat Transaksi Terakhir</h4>
</div>

<div class="panel-body" style="overflow-x:auto;">
<!-- overflow-x:auto = biar tabel bisa discroll kalau kepanjangan -->

<table class="table table-bordered table-striped">

<tr>
    <th>No</th>
    <th>ID Transaksi</th>
    <th>Tanggal</th>
    <th>Pelanggan</th>
    <th>Berat</th>
    <th>Selesai</th>
    <th>Harga</th>
    <th>Status</th>
    <th>Opsi</th>
</tr>

<!-- looping data transaksi dari controller -->
<?php $no = 1; foreach ($transaksi as $d): ?>
<tr>
    <!-- nomor urut -->
    <td><?= $no++; ?></td>

    <!-- data transaksi -->
    <td><?= $d['transaksi_id']; ?></td>
    <td><?= $d['transaksi_tgl']; ?></td>
    <td><?= $d['pelanggan_nama']; ?></td>
    <td><?= $d['transaksi_berat']; ?></td>
    <td><?= $d['transaksi_tgl_selesai']; ?></td>

    <!-- format rupiah -->
    <td><?= "Rp." . number_format($d['transaksi_harga']); ?></td>

    <!-- status transaksi -->
    <td>
        <?php if ($d['transaksi_status']=='0'): ?>
            <!-- status proses -->
            <span class="label label-warning">PROSES</span>

        <?php elseif ($d['transaksi_status']=='1'): ?>
            <!-- status dicuci -->
            <span class="label label-info">DICUCI</span>

        <?php else: ?>
            <!-- status selesai -->
            <span class="label label-success">SELESAI</span>
        <?php endif; ?>
    </td>

    <!-- tombol aksi -->
    <td>
        <!-- lihat invoice -->
        <a href="<?= base_url('transaksi/invoice/'.$d['transaksi_id']) ?>" class="btn btn-sm btn-warning">Invoice</a>

        <!-- edit pelanggan -->
        <a href="<?= base_url('pelanggan/edit/'.$d['pelanggan_id']) ?>" class="btn btn-sm btn-info">Edit</a>

        <!-- hapus pelanggan -->
        <a href="<?= base_url('pelanggan/hapus/'.$d['pelanggan_id']) ?>" class="btn btn-sm btn-danger">Hapus</a>
    </td>
</tr>
<?php endforeach; ?>

</table>
</div>
</div>

</div> <!-- end container -->

</body>
</html>