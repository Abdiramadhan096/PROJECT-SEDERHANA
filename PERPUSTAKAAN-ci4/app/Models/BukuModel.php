<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table            = 'buku';
    protected $primaryKey       = 'id_buku';
    protected $returnType       = 'array';
    protected $useAutoIncrement = true;
    protected $useTimestamps   = false;

    protected $allowedFields = [
        'judul',
        'penulis',
        'tahun_terbit',
    ];
}