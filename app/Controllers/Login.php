<?php

namespace App\Controllers; // namespace controller di CodeIgniter

use App\Models\M_admin; // memanggil model untuk data admin (login)
use App\Models\M_dashboard; // memanggil model untuk data dashboard

class Login extends BaseController // membuat controller Login
{
    public function index()
    {
        return view('login'); 
        // menampilkan halaman login (view login.php)
    }

    public function proses()
    {
        $session = session(); // mengambil session
        $model = new M_admin(); // memanggil model admin

        $username = $this->request->getPost('username'); 
        // mengambil input username dari form

        $password = $this->request->getPost('password'); 
        // mengambil input password dari form

        // ambil data user berdasarkan username
        $user = $model->where('username', $username)->first(); 
        // mencari data user di database berdasarkan username

        // cek user + verifikasi password
        if ($user && $user['password'] == md5($password)) {
        // jika user ditemukan DAN password cocok

            $session->set([
                'username' => $user['username'], // simpan username ke session
                'status' => 'login' // tandai bahwa user sudah login
            ]);

            return redirect()->to('/dashboard'); 
            // redirect ke halaman dashboard

        } else {
            return redirect()->to('/login?pesan=gagal'); 
            // jika gagal login, kembali ke login dengan pesan error
        }
    }

    public function dashboard()
    {
    $model = new M_dashboard(); 
    // memanggil model dashboard untuk mengambil data

    $data = [
        'jumlah_pelanggan' => $model->jumlah_pelanggan(), // ambil jumlah pelanggan
        'proses' => $model->proses(), // jumlah cucian proses
        'siap' => $model->siap(), // jumlah cucian dicuci
        'selesai' => $model->selesai(), // jumlah cucian selesai
        'transaksi' => $model->transaksi_terakhir(), // data transaksi terakhir
    ];

    return view('dashboard', $data); 
    // menampilkan view dashboard + kirim data
    }

    public function logout()
    {
        session()->destroy(); 
        // menghapus semua session (logout)

        return redirect()->to('/login?pesan=logout'); 
        // kembali ke login dengan pesan logout
    }
}