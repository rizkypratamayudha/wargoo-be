<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tr_tagihan extends Model
{
    use HasFactory;

    protected $table = "tr_tagihan";

    protected $fillable = [
        'rumah_id',
        'penghuni_id',
        'jenis_iuran_id',
        'pembayaran_id',
        'periode',
        'nominal',
        'status',
        'tanggal_bayar'
    ];

    protected $appends = ['periode_label'];

    public function getPeriodeLabelAttribute()
    {
        return Carbon::parse($this->periode)->translatedFormat('F Y');
    }

    public function rumah()
    {
        return $this->belongsTo(mst_rumah::class, 'rumah_id', 'id');
    }

    public function penghuni()
    {
        return $this->belongsTo(mst_penghuni::class, 'penghuni_id', 'id');
    }

    public function jenisIuran()
    {
        return $this->belongsTo(mst_jenis_iuran::class, 'jenis_iuran_id', 'id');
    }

    public function pembayaran()
    {
        return $this->belongsTo(tr_pembayaran::class, 'pembayaran_id', 'id');
    }
}
