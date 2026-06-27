<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class tr_rumah_penghuni extends Model
{
    use HasFactory;

    protected $table = 'tr_rumah_penghuni';

    protected $fillable = [
        'rumah_id',
        'penghuni_id',
        'tanggal_mulai',
        'tanggal_selesai',
    ];

    protected $appends = ['computed_status'];

    public function getComputedStatusAttribute()
    {
        $today = Carbon::now()->startOfDay();

        if (!$this->tanggal_selesai) {
            return 'aktif';
        }

        $selesai = Carbon::parse($this->tanggal_selesai)->startOfDay();

        if ($selesai->lt($today)) {
            return 'berakhir';
        }

        if ($selesai->diffInDays($today) <= 30) {
            return 'mendekati_berakhir';
        }

        return 'aktif';
    }

    public function rumah()
    {
        return $this->belongsTo(mst_rumah::class, 'rumah_id', 'id');
    }

    public function penghuni()
    {
        return $this->belongsTo(mst_penghuni::class, 'penghuni_id', 'id');
    }
}
