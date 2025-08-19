<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pasar extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'gambar',
        'alamat',
        'jenis_pasar',
        'No_pasar',
        'nama_produk',
        'luas',
        'tgl_data'
    ];
}
