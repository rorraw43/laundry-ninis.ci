<?php

namespace App\Controllers; // namespace controller

use App\Models\M_pelanggan; // memanggil model pelanggan

class Pelanggan extends BaseController // controller untuk mengelola data pelanggan
{
    public function index()
    {
        $model = new M_pelanggan(); 
        // membuat object model pelanggan

        $data['pelanggan'] = $model->getAll(); 
        // mengambil semua data pelanggan dari database

        return view('pelanggan', $data); 
        // menampilkan halaman pelanggan + kirim data ke view
    }

    public function tambah()
    {
        return view('pelanggan_tambah'); 
        // menampilkan form tambah pelanggan
    }

    public function simpan()
    {
        $model = new M_pelanggan(); 
        // memanggil model

        $model->save([
            'pelanggan_nama' => $this->request->getPost('nama'), 
            // ambil input nama dari form

            'pelanggan_hp' => $this->request->getPost('hp'), 
            // ambil input nomor HP

            'pelanggan_alamat' => $this->request->getPost('alamat'), 
            // ambil input alamat
        ]);

        return redirect()->to('/pelanggan'); 
        // setelah simpan, kembali ke halaman pelanggan
    }

    public function edit($id)
    {
        $model = new \App\Models\M_pelanggan(); 
        // memanggil model pelanggan

        $data['pelanggan'] = $model->find($id); 
        // mengambil data pelanggan berdasarkan ID

        return view('pelanggan_edit', $data); 
        // menampilkan halaman edit + data pelanggan
    }

    public function update()
    {
        $model = new \App\Models\M_pelanggan(); 
        // memanggil model

        $model->update($this->request->getPost('id'), [
            'pelanggan_nama' => $this->request->getPost('nama'), 
            // update nama

            'pelanggan_hp' => $this->request->getPost('hp'), 
            // update nomor HP

            'pelanggan_alamat' => $this->request->getPost('alamat'), 
            // update alamat
        ]);

        return redirect()->to('/pelanggan'); 
        // kembali ke halaman pelanggan setelah update
    }

    public function hapus($id)
    {
        $model = new \App\Models\M_pelanggan(); 
        // memanggil model

        $model->delete($id); 
        // menghapus data pelanggan berdasarkan ID

        return redirect()->to('/pelanggan'); 
        // kembali ke halaman pelanggan
    }
}