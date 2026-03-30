<?php include 'template/header.php'; ?>
<!-- memanggil header (navbar + cek login) -->

<div class="container">
<!-- container utama -->

<div class="panel">

<div class="panel-heading">
    <h4>Data Pelanggan</h4>
    <!-- judul halaman -->
</div>

<div class="panel-body">

<a href="<?= base_url('pelanggan/tambah') ?>" class="btn btn-sm btn-info pull-right">Tambah</a>
<!-- tombol untuk menuju halaman tambah pelanggan -->

<br><br>

<table class="table table-bordered table-striped">
<!-- tabel untuk menampilkan data pelanggan -->

<tr>
    <th>No</th>
    <th>Nama</th>
    <th>HP</th>
    <th>Alamat</th>
    <th>OPSI</th>
    <!-- kolom opsi untuk edit & hapus -->
</tr>

<?php $no=1; foreach($pelanggan as $d): ?>
<!-- looping data pelanggan dari controller -->

<tr>
    <td><?= $no++; ?></td>
    <!-- nomor urut -->

    <td><?= $d['pelanggan_nama']; ?></td>
    <!-- nama pelanggan -->

    <td><?= $d['pelanggan_hp']; ?></td>
    <!-- nomor HP -->

    <td><?= $d['pelanggan_alamat']; ?></td>
    <!-- alamat -->

    <td>
        <a href="<?= base_url('pelanggan/edit/'.$d['pelanggan_id']) ?>" class="btn btn-sm btn-info">Edit</a>
        <!-- tombol edit, mengirim ID ke controller -->

        <a href="<?= base_url('pelanggan/hapus/'.$d['pelanggan_id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</a>
        <!-- tombol hapus -->
        <!-- onclick confirm untuk konfirmasi sebelum menghapus -->
    </td>
</tr>

<?php endforeach; ?>
<!-- akhir looping -->

</table>

</div>
</div>
</div>

</body>
</html>