<?php

namespace App\Models;

use CodeIgniter\Model;

class M_pelanggan extends Model
{
    protected $table = 'pelanggan'; // tabel pelanggan
    protected $primaryKey = 'pelanggan_id'; // primary key pelanggan
    protected $allowedFields = ['pelanggan_nama', 'pelanggan_hp', 'pelanggan_alamat']; 
    // field yang boleh disimpan/update

    public function getAll()
    {
        // mengambil semua data pelanggan
        return $this->findAll(); 
    }
}