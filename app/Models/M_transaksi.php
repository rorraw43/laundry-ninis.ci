<?php

namespace App\Models;

use CodeIgniter\Model;

class M_transaksi extends Model
{
    protected $table = 'transaksi'; // tabel transaksi
    protected $primaryKey = 'transaksi_id'; // primary key transaksi
    protected $allowedFields = [
        'transaksi_tgl',
        'pelanggan_id',
        'transaksi_harga',
        'transaksi_berat',
        'transaksi_tgl_selesai',
        'transaksi_status'
    ]; 
    // field yang boleh diinput/update

    public function getAll()
    {
        // ambil data transaksi + join ke pelanggan
        return $this->db->table('transaksi')
            ->join('pelanggan', 'transaksi.pelanggan_id = pelanggan.pelanggan_id')
            ->orderBy('transaksi.transaksi_id', 'DESC') // urut terbaru
            ->limit(10) // tampilkan 10 data terakhir
            ->get()
            ->getResultArray(); // hasil dalam bentuk array
    }

    public function getPelanggan()
    {
        // ambil semua data pelanggan (untuk dropdown)
        return $this->db->table('pelanggan')->get()->getResultArray();
    }

    public function getHarga()
    {
        // ambil data harga per kilo dari tabel harga
        return $this->db->table('harga')->get()->getRowArray(); 
        // rowArray = ambil 1 baris saja
    }
}