<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tr_pengeluaran extends Model
{
    use HasFactory;

    protected $table = 'tr_pengeluaran';

    protected $fillable = [
        'kategori_pengeluaran_id',
        'dicatat_oleh',
        'deskripsi',
        'nominal',
        'tanggal',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'nominal' => 'decimal:2',
    ];

    public function kategoriPengeluaran()
    {
        return $this->belongsTo(mst_kategori_pengeluaran::class, 'kategori_pengeluaran_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(mst_user::class, 'dicatat_oleh', 'id');
    }
}
