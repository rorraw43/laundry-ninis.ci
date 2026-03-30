<?php

namespace App\Models;

use CodeIgniter\Model;

class M_admin extends Model
{
    protected $table = 'admin'; // nama tabel di database
    protected $primaryKey = 'id'; // primary key (id unik user)

    protected $allowedFields = ['username', 'password']; 
    // field yang boleh diisi / diupdate (biar aman dari manipulasi data)

    // ambil user berdasarkan username saja
    public function getUser($username)
    {
        // mencari data user berdasarkan username
        return $this->where('username', $username)->first(); 
        // first() = ambil 1 data saja (karena username unik)
    }
}