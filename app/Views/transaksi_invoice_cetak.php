<?php include 'template/header.php'; ?> <!-- memanggil header (navbar + cek login) -->

<div class="col-md-10 col-md-offset-1"> <!-- container tengah -->

<?php foreach($transaksi as $t): ?> <!-- looping data transaksi (biasanya 1 data saja) -->

<center><h2>LAUNDRY RPL</h2></center> <!-- judul invoice -->

<br><br>

<table class="table">
<tr><th>No. Invoice</th><th>:</th><th>INVOICE-<?= $t['transaksi_id'] ?></th></tr> <!-- nomor invoice -->
<tr><th>TGL Laundry</th><th>:</th><th><?= $t['transaksi_tgl'] ?></th></tr> <!-- tanggal masuk -->
<tr><th>Nama</th><th>:</th><th><?= $t['pelanggan_nama'] ?></th></tr> <!-- nama pelanggan -->
<tr><th>HP</th><th>:</th><th><?= $t['pelanggan_hp'] ?></th></tr> <!-- nomor HP -->
<tr><th>Alamat</th><th>:</th><th><?= $t['pelanggan_alamat'] ?></th></tr> <!-- alamat -->
<tr><th>Berat</th><th>:</th><th><?= $t['transaksi_berat'] ?></th></tr> <!-- berat cucian -->
<tr><th>Selesai</th><th>:</th><th><?= $t['transaksi_tgl_selesai'] ?></th></tr> <!-- tanggal selesai -->

<tr>
<th>Status</th><th>:</th>
<td>
<?php if($t['transaksi_status']=="0"): ?> <!-- kondisi status -->
<span class="label label-warning">PROSES</span>
<?php elseif($t['transaksi_status']=="1"): ?>
<span class="label label-info">DICUCI</span>
<?php else: ?>
<span class="label label-success">SELESAI</span>
<?php endif; ?>
</td>
</tr>

<tr>
<th>Harga</th><th>:</th>
<th><?= "Rp.".number_format($t['transaksi_harga']) ?></th> <!-- format harga rupiah -->
</tr>
</table>

<h4 class="text-center">Daftar Cucian</h4> <!-- judul detail -->

<table class="table table-bordered">
<tr><th>Jenis</th><th>Jumlah</th></tr>

<?php foreach($pakaian as $p): ?> <!-- looping detail pakaian -->
<tr>
<td><?= $p['pakaian_jenis'] ?></td> <!-- jenis pakaian -->
<td><?= $p['pakaian_jumlah'] ?></td> <!-- jumlah -->
</tr>
<?php endforeach; ?>

</table>

<p class="text-center"><i>"Terima Kasih Atas Kepercayaan Anda"</i></p> <!-- penutup -->

<?php endforeach; ?> <!-- end loop transaksi -->

<script>
window.print(); // otomatis membuka print saat halaman dibuka
</script>

</div>