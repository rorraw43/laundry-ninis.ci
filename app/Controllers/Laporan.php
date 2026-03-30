<?php

namespace App\Controllers;

class Laporan extends BaseController
{
    public function index()
    {
        // koneksi database
        $db = \Config\Database::connect();

        // ambil input filter tanggal dari form (GET)
        $tgl_dari = $this->request->getGet('tgl_dari');
        $tgl_sampai = $this->request->getGet('tgl_sampai');

        // default data kosong
        $data['transaksi'] = [];

        // jika tanggal diisi
        if ($tgl_dari && $tgl_sampai) {
            // ambil data transaksi sesuai rentang tanggal
            $data['transaksi'] = $db->table('transaksi')
                ->join('pelanggan', 'transaksi.pelanggan_id = pelanggan.pelanggan_id') // join tabel pelanggan
                ->where('DATE(transaksi_tgl) >=', $tgl_dari) // dari tanggal
                ->where('DATE(transaksi_tgl) <=', $tgl_sampai) // sampai tanggal
                ->orderBy('transaksi_id', 'DESC') // urut terbaru
                ->get()
                ->getResultArray();
        }

        // kirim juga tanggal ke view
        $data['tgl_dari'] = $tgl_dari;
        $data['tgl_sampai'] = $tgl_sampai;

        // tampilkan ke view laporan.php
        return view('laporan', $data);
    }

    public function cetak()
    {
        // koneksi database
        $db = \Config\Database::connect();

        // ambil parameter dari URL
        $dari = $this->request->getGet('dari');
        $sampai = $this->request->getGet('sampai');

        // ambil data transaksi sesuai filter
        $data['transaksi'] = $db->table('transaksi')
            ->join('pelanggan', 'transaksi.pelanggan_id = pelanggan.pelanggan_id')
            ->where('DATE(transaksi_tgl) >=', $dari)
            ->where('DATE(transaksi_tgl) <=', $sampai)
            ->orderBy('transaksi_id', 'DESC')
            ->get()
            ->getResultArray();

        // kirim data tanggal ke view
        $data['dari'] = $dari;
        $data['sampai'] = $sampai;

        // tampilkan view khusus cetak (auto print)
        return view('laporan_cetak', $data);
    }
}