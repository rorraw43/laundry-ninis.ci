<?php include 'template/header.php'; ?> <!-- memanggil header (navbar + cek login) -->

<div class="container">
<div class="panel">

<div class="panel-heading">
    <h4>Data Transaksi Laundry</h4> <!-- judul halaman -->
</div>

<div class="panel-body">

<a href="<?= base_url('transaksi/tambah') ?>" class="btn btn-sm btn-info pull-right">Transaksi Baru</a> <!-- tombol tambah transaksi -->
<br><br>

<table class="table table-bordered table-striped"> <!-- tabel data transaksi -->

<tr>
    <th>No</th>
    <th>Pelanggan</th>
    <th>Tanggal</th>
    <th>Invoice</th>
    <th>Harga</th>
    <th>Berat</th>
    <th>Selesai</th>
    <th>Status</th>
    <th>OPSI</th>
</tr>

<?php $no=1; foreach($transaksi as $d): ?> <!-- looping data transaksi -->
<tr>
    <td><?= $no++; ?></td> <!-- nomor urut -->
    <td><?= $d['pelanggan_nama']; ?></td> <!-- nama pelanggan -->
    <td><?= $d['transaksi_tgl']; ?></td> <!-- tanggal transaksi -->
    <td>INVOICE-<?= $d['transaksi_id']; ?></td> <!-- kode invoice -->
    <td><?= $d['transaksi_harga']; ?></td> <!-- harga -->
    <td><?= $d['transaksi_berat']; ?></td> <!-- berat cucian -->
    <td><?= $d['transaksi_tgl_selesai']; ?></td> <!-- tanggal selesai -->
    <td>
        <?php if ($d['transaksi_status']=='0'): ?> <!-- kondisi status -->
            <span class="label label-warning">PROSES</span>
        <?php elseif ($d['transaksi_status']=='1'): ?>
            <span class="label label-info">DICUCI</span>
        <?php else: ?>
            <span class="label label-success">SELESAI</span>
        <?php endif; ?>
    </td>
    <td>
        <a href="<?= base_url('transaksi/invoice/'.$d['transaksi_id']) ?>" class="btn btn-sm btn-warning">Invoice</a> <!-- lihat invoice -->
        <a href="<?= base_url('transaksi/edit/'.$d['transaksi_id']) ?>" class="btn btn-sm btn-info">Edit</a> <!-- edit transaksi -->
        <a href="<?= base_url('transaksi/hapus/'.$d['transaksi_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a> <!-- hapus dengan konfirmasi -->
    </td>
</tr>
<?php endforeach; ?>

</table>

</div>
</div>
</div>

</body>
</html>