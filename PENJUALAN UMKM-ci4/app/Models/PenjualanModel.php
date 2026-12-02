<?php

namespace App\Models;

use CodeIgniter\Model;

class PenjualanModel extends Model
{
    protected $table = 'penjualan_umkm';
    protected $primaryKey = 'id_penjualan';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';

    protected $allowedFields = [
        'nama_produk',
        'kategori',
        'stok'
    ];

    protected $useTimestamps = false;
}