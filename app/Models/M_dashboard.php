<?php

namespace App\Models;

use CodeIgniter\Model;

class M_dashboard extends Model
{
    public function jumlah_pelanggan()
    {
        // menghitung jumlah seluruh data pelanggan
        return $this->db->table('pelanggan')->countAll();
    }

    public function proses()
    {
        // menghitung transaksi dengan status = 0 (PROSES)
        return $this->db->table('transaksi')
            ->where('transaksi_status', '0')
            ->countAllResults();
    }

    public function siap()
    {
        // menghitung transaksi dengan status = 1 (DICUCI)
        return $this->db->table('transaksi')
            ->where('transaksi_status', '1')
            ->countAllResults();
    }

    public function selesai()
    {
        // menghitung transaksi dengan status = 2 (SELESAI)
        return $this->db->table('transaksi')
            ->where('transaksi_status', '2')
            ->countAllResults();
    }

    public function transaksi_terakhir()
    {
        // mengambil 10 transaksi terakhir + data pelanggan (join)
        return $this->db->table('transaksi')
            ->join('pelanggan', 'transaksi.pelanggan_id = pelanggan.pelanggan_id')
            ->orderBy('transaksi_id', 'DESC') // urut terbaru
            ->limit(10) // batasi 10 data
            ->get()
            ->getResultArray(); // hasil dalam bentuk array
    }
}