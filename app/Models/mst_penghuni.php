<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mst_penghuni extends Model
{
    use HasFactory;

    protected $table = 'mst_penghuni';

    protected $fillable = [
        'nama_lengkap',
        'foto_ktp',
        'status_penghuni',
        'no_telepon',
        'status_pernikahan'
    ];
}
