<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/test', 'Test::index');
$routes->get('/login', 'Login::index');
$routes->post('/login/proses', 'Login::proses');
$routes->get('dashboard', 'Dashboard::index');
// ==================== PELANGGAN ====================

$routes->get('/pelanggan', 'Pelanggan::index'); 
// menampilkan halaman data pelanggan

$routes->get('/pelanggan/tambah', 'Pelanggan::tambah'); 
// menampilkan form tambah pelanggan

$routes->post('/pelanggan/simpan', 'Pelanggan::simpan'); 
// memproses input data pelanggan baru ke database

$routes->get('/pelanggan/edit/(:num)', 'Pelanggan::edit/$1'); 
// membuka halaman edit pelanggan berdasarkan ID (angka)

// (:num) = parameter angka (id pelanggan)
// $1 = nilai dari parameter tersebut dikirim ke controller

$routes->post('/pelanggan/update', 'Pelanggan::update'); 
// memproses perubahan data pelanggan

$routes->get('/pelanggan/hapus/(:num)', 'Pelanggan::hapus/$1'); 
// menghapus data pelanggan berdasarkan ID


// ==================== TRANSAKSI ====================

$routes->get('/transaksi', 'Transaksi::index'); 
// menampilkan daftar transaksi laundry

$routes->get('/transaksi/tambah', 'Transaksi::tambah'); 
// menampilkan form tambah transaksi

$routes->post('/transaksi/simpan', 'Transaksi::simpan'); 
// menyimpan transaksi baru ke database

$routes->get('/transaksi/edit/(:num)', 'Transaksi::edit/$1'); 
// membuka halaman edit transaksi berdasarkan ID

$routes->post('/transaksi/update', 'Transaksi::update'); 
// memproses update data transaksi

$routes->get('/transaksi/hapus/(:num)', 'Transaksi::hapus/$1'); 
// menghapus data transaksi berdasarkan ID


// ==================== LAPORAN ====================

$routes->get('/laporan', 'Laporan::index'); 
// menampilkan halaman filter laporan (tanggal dari - sampai)

$routes->get('/laporan/cetak', 'Laporan::cetak'); 
// menampilkan halaman cetak laporan (print data transaksi)


// ==================== PENGATURAN ====================

$routes->get('/pengaturan/harga', 'Pengaturan::harga'); 
// menampilkan halaman pengaturan harga per kilo laundry

$routes->post('/pengaturan/updateHarga', 'Pengaturan::updateHarga'); 
// memproses perubahan harga laundry

$routes->get('/pengaturan/password', 'Pengaturan::password'); 
// menampilkan halaman ganti password admin

$routes->post('/pengaturan/updatePassword', 'Pengaturan::updatePassword'); 
// memproses perubahan password admin


// ==================== LOGIN & LOGOUT ====================

$routes->get('/logout', 'Login::logout'); 
// logout (menghapus session dan kembali ke login)


// ==================== INVOICE ====================

$routes->get('/transaksi/invoice/(:num)', 'Transaksi::invoice/$1'); 
// menampilkan detail invoice transaksi berdasarkan ID

$routes->get('/transaksi/invoice_cetak/(:num)', 'Transaksi::invoice_cetak/$1'); 
// menampilkan halaman cetak invoice (print)

?>