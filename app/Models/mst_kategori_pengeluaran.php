<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mst_kategori_pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'mst_kategori_pengeluaran';

    protected $fillable = [
        'nama',
        'tipe'
    ];
}
