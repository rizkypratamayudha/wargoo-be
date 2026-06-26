<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class mst_jenis_iuran extends Model
{
    use HasFactory;

    protected $table = "mst_jenis_iuran";

    protected $fillable = [
        'nama',
        'nominal',
        'periode'
    ];
}
