<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'buku_id',
        'nama_peminjam',
        'tgl_pinjam',
        'tgl_kembali',
        'status'
    ];

    protected $useTimestamps = true; // otomatis pakai created_at & updated_at
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}