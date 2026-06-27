<?php

namespace App\Models;

use Carbon\Carbon;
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

    protected $appends = ['status_rumah'];

    public function hunian()
    {
        return $this->hasMany(tr_rumah_penghuni::class, 'rumah_id', 'id');
    }

    public function getStatusRumahAttribute(): string
    {
        $now = Carbon::now();

        $active = $this->hunian()
            ->where(function ($q) use ($now) {
                $q->whereNull('tanggal_mulai')
                    ->orWhere('tanggal_mulai', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', $now);
            })
            ->first();

        return $active ? 'dihuni' : 'tidak_dihuni';
    }
}
