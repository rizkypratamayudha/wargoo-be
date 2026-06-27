<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tr_pembayaran extends Model
{
    use HasFactory;

    protected $table = 'tr_pembayaran';

    protected $fillable = [
        'penghuni_id',
        'rumah_id',
        'dicatat_oleh',
        'tanggal_bayar',
        'total_bayar',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'total_bayar' => 'decimal:2',
    ];

    public function penghuni()
    {
        return $this->belongsTo(mst_penghuni::class, 'penghuni_id', 'id');
    }

    public function rumah()
    {
        return $this->belongsTo(mst_rumah::class, 'rumah_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(mst_user::class, 'dicatat_oleh', 'id');
    }

    public function tagihan()
    {
        return $this->hasMany(tr_tagihan::class, 'pembayaran_id', 'id');
    }
}
