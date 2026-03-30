<?php

namespace App\Controllers;

class Pengaturan extends BaseController
{
    public function harga()
    {
        // koneksi ke database
        $db = \Config\Database::connect();

        // ambil data harga dari tabel harga (1 baris saja)
        $data['harga'] = $db->table('harga')->get()->getRowArray();

        // tampilkan ke view harga.php
        return view('harga', $data);
    }

    public function updateHarga()
    {
        // koneksi database
        $db = \Config\Database::connect();

        // ambil input harga dari form
        $harga = $this->request->getPost('harga');

        // update harga di database
        $db->table('harga')->update([
            'harga_per_kilo' => $harga
        ]);

        // simpan pesan sementara (flashdata) untuk ditampilkan di view
        session()->setFlashdata('pesan', 'Harga berhasil diubah!');

        // redirect kembali ke halaman harga
        return redirect()->to('/pengaturan/harga');
    }

    public function password()
    {
        // tampilkan halaman ganti password
        return view('password');
    }

    public function updatePassword()
    {
        // koneksi database
        $db = \Config\Database::connect();

        // ambil password baru dari form
        $password = $this->request->getPost('password_baru');

        // hash password agar aman (WAJIB, jangan simpan plain text)
        $hash = password_hash($password, PASSWORD_DEFAULT);

        // update password admin (sementara pakai id=1)
        $db->table('admin')->where('id', 1)->update([
            'password' => $hash
        ]);

        // simpan pesan sukses
        session()->setFlashdata('pesan', 'Password berhasil diubah!');

        // redirect kembali ke halaman password
        return redirect()->to('/pengaturan/password');
    }
}