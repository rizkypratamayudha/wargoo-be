<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mst_rumah extends Model
{
    use HasFactory;

    protected $table = 'mst_rumah';

    protected $fillable = [
        'nomor_rumah',
        'alamat',
        'kategori',
    ];
}
