<?php

namespace App\Controllers; // namespace controller

use App\Models\M_transaksi; // memanggil model transaksi

class Transaksi extends BaseController // controller transaksi
{
    public function index()
    {
        $model = new M_transaksi(); 
        // membuat object model transaksi

        $data['transaksi'] = $model->getAll(); 
        // mengambil semua data transaksi

        return view('transaksi', $data); 
        // menampilkan halaman transaksi + data
    }

    public function tambah()
    {
        $model = new M_transaksi(); 

        $data['pelanggan'] = $model->getPelanggan(); 
        // mengambil data pelanggan untuk dropdown

        return view('transaksi_tambah', $data); 
        // menampilkan form tambah transaksi
    }

    public function simpan()
    {
        $model = new M_transaksi();

        $pelanggan = $this->request->getPost('pelanggan'); 
        // ambil id pelanggan

        $berat = $this->request->getPost('berat'); 
        // ambil berat cucian

        $tgl_selesai = $this->request->getPost('tgl_selesai'); 
        // ambil tanggal selesai

        $tgl = date('Y-m-d'); 
        // tanggal hari ini

        $status = 0; 
        // status awal = proses

        // ambil harga
        $harga_data = $model->getHarga(); 
        // ambil harga per kilo dari database

        $harga = $berat * $harga_data['harga_per_kilo']; 
        // hitung total harga

        // insert transaksi
        $model->insert([
            'transaksi_tgl' => $tgl,
            'pelanggan_id' => $pelanggan,
            'transaksi_harga' => $harga,
            'transaksi_berat' => $berat,
            'transaksi_tgl_selesai' => $tgl_selesai,
            'transaksi_status' => $status,
        ]);

        $id_terakhir = $model->insertID(); 
        // mengambil ID transaksi terakhir

        // detail pakaian
        $jenis = $this->request->getPost('jenis_pakaian'); 
        // array jenis pakaian

        $jumlah = $this->request->getPost('jumlah_pakaian'); 
        // array jumlah pakaian

        $db = \Config\Database::connect(); 
        // koneksi database

        for ($i = 0; $i < count($jenis); $i++) {
            // looping input pakaian

            if ($jenis[$i] != "") {
                // jika tidak kosong

                $db->table('pakaian')->insert([
                    'transaksi_id' => $id_terakhir,
                    'pakaian_jenis' => $jenis[$i],
                    'pakaian_jumlah' => $jumlah[$i],
                ]);
            }
        }

        return redirect()->to('/transaksi'); 
        // kembali ke halaman transaksi
    }

    public function edit($id)
    {
        $db = \Config\Database::connect();

        $transaksi = $db->table('transaksi')->where('transaksi_id', $id)->get()->getRowArray(); 
        // ambil data transaksi

        $pelanggan = $db->table('pelanggan')->get()->getResultArray(); 
        // ambil semua pelanggan

        $pakaian = $db->table('pakaian')->where('transaksi_id', $id)->get()->getResultArray(); 
        // ambil detail pakaian

        return view('transaksi_edit', [
            'transaksi' => $transaksi,
            'pelanggan' => $pelanggan,
            'pakaian' => $pakaian
        ]);
        // kirim semua data ke view edit
    }

    public function update()
    {
        $db = \Config\Database::connect();

        $id = $this->request->getPost('id'); 
        // ambil id transaksi

        $pelanggan = $this->request->getPost('pelanggan'); 
        // ambil pelanggan

        $berat = $this->request->getPost('berat'); 
        // ambil berat

        $tgl_selesai = $this->request->getPost('tgl_selesai'); 
        // ambil tanggal selesai

        $status = $this->request->getPost('status'); 
        // ambil status

        // ambil harga
        $h = $db->table('harga')->get()->getRowArray(); 
        // ambil harga per kilo

        $harga = $berat * $h['harga_per_kilo']; 
        // hitung harga

        // update transaksi
        $db->table('transaksi')->where('transaksi_id', $id)->update([
            'pelanggan_id' => $pelanggan,
            'transaksi_harga' => $harga,
            'transaksi_berat' => $berat,
            'transaksi_tgl_selesai' => $tgl_selesai,
            'transaksi_status' => $status,
        ]);

        // hapus detail lama
        $db->table('pakaian')->where('transaksi_id', $id)->delete(); 
        // hapus semua pakaian lama

        // insert ulang
        $jenis = $this->request->getPost('pakaian_jenis'); 
        $jumlah = $this->request->getPost('pakaian_jumlah');

        for ($i = 0; $i < count($jenis); $i++) {
            if ($jenis[$i] != "") {
                $db->table('pakaian')->insert([
                    'transaksi_id' => $id,
                    'pakaian_jenis' => $jenis[$i],
                    'pakaian_jumlah' => $jumlah[$i],
                ]);
            }
        }

        return redirect()->to('/transaksi'); 
        // kembali ke halaman transaksi
    }

    public function hapus($id)
    {
        $db = \Config\Database::connect();

        $db->table('transaksi')->where('transaksi_id', $id)->delete(); 
        // hapus transaksi

        $db->table('pakaian')->where('transaksi_id', $id)->delete(); 
        // hapus detail pakaian

        return redirect()->to('/transaksi'); 
        // kembali ke halaman transaksi
    }

    public function invoice($id)
    {
        $db = \Config\Database::connect();

        $transaksi = $db->query("
            SELECT * FROM transaksi 
            JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.pelanggan_id
            WHERE transaksi_id = '$id'
        ")->getResultArray();
        // ambil data transaksi + pelanggan

        $pakaian = $db->query("
            SELECT * FROM pakaian WHERE transaksi_id = '$id'
        ")->getResultArray();
        // ambil detail pakaian

        return view('transaksi_invoice', [
            'transaksi' => $transaksi,
            'pakaian' => $pakaian
        ]);
        // tampilkan halaman invoice
    }

    public function invoice_cetak($id)
    {
        $db = \Config\Database::connect();

        $transaksi = $db->query("
            SELECT * FROM transaksi 
            JOIN pelanggan ON transaksi.pelanggan_id = pelanggan.pelanggan_id
            WHERE transaksi_id = '$id'
        ")->getResultArray();
        // ambil data transaksi

        $pakaian = $db->query("
            SELECT * FROM pakaian WHERE transaksi_id = '$id'
        ")->getResultArray();
        // ambil detail pakaian

        return view('transaksi_invoice_cetak', [
            'transaksi' => $transaksi,
            'pakaian' => $pakaian
        ]);
        // tampilkan halaman cetak invoice
    }
}