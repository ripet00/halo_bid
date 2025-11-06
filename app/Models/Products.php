<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Products extends Model
{
    protected $fillable = [
        'nama_produk',
        'deskripsi',
        'cara_penggunaan',
        'file_name',
        'file_path',
        'harga',
    ];
}

