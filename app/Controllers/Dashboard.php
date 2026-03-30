<?php

namespace App\Controllers;

use App\Models\M_dashboard;

class Dashboard extends BaseController
{
    public function index()
    {
        $m = new M_dashboard();

        $data = [
            'jumlah_pelanggan' => $m->jumlah_pelanggan(),
            'proses'           => $m->proses(),
            'siap'             => $m->siap(),
            'selesai'          => $m->selesai(),
            'transaksi'        => $m->transaksi_terakhir(),
        ];

        return view('dashboard', $data);
    }
}