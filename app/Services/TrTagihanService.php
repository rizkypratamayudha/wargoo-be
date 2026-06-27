<?php

namespace App\Services;

use App\Models\mst_jenis_iuran;
use App\Models\mst_rumah;
use App\Models\tr_pembayaran;
use App\Models\tr_rumah_penghuni;
use App\Models\tr_tagihan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrTagihanService
{
    public function generateTagihan(string $periode, array $jenisIuranIds)
    {
        $periodDate = Carbon::parse($periode)->startOfMonth();
        $periodEnd = Carbon::parse($periode)->endOfMonth();

        $activeHunian = tr_rumah_penghuni::with('rumah', 'penghuni')
            ->where(function ($query) use ($periodEnd) {
                $query->whereNull('tanggal_mulai')
                    ->orWhere('tanggal_mulai', '<=', $periodEnd);
            })
            ->where(function ($query) use ($periodDate) {
                $query->whereNull('tanggal_selesai')
                    ->orWhere('tanggal_selesai', '>=', $periodDate);
            })
            ->get();

        $jenisIurans = mst_jenis_iuran::whereIn('id', $jenisIuranIds)->get();

        $created = [];
        $skipped = 0;

        foreach ($activeHunian as $hunian) {
            foreach ($jenisIurans as $iuran) {
                $exists = tr_tagihan::where('rumah_id', $hunian->rumah_id)
                    ->where('jenis_iuran_id', $iuran->id)
                    ->where('periode', $periodDate->format('Y-m-d'))
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                $tagihan = tr_tagihan::create([
                    'rumah_id' => $hunian->rumah_id,
                    'penghuni_id' => $hunian->penghuni_id,
                    'jenis_iuran_id' => $iuran->id,
                    'periode' => $periodDate->format('Y-m-d'),
                    'nominal' => $iuran->nominal,
                    'status' => 'belum_lunas',
                ]);

                $created[] = $tagihan;
            }
        }

        return [
            'created' => count($created),
            'skipped' => $skipped,
            'data' => $created,
        ];
    }

    public function bayarTagihan($id, array $data)
    {
        $tagihan = tr_tagihan::find($id);
        if (!$tagihan) {
            return null;
        }

        return DB::transaction(function () use ($tagihan, $data) {
            $tanggalBayar = $data['tanggal_bayar'] ?? Carbon::now()->format('Y-m-d');
            $userId = Auth::id();

            $pembayaran = tr_pembayaran::create([
                'penghuni_id' => $tagihan->penghuni_id,
                'rumah_id' => $tagihan->rumah_id,
                'dicatat_oleh' => $userId,
                'tanggal_bayar' => $tanggalBayar,
                'total_bayar' => $tagihan->nominal,
                'keterangan' => 'Pembayaran tagihan ' . ($tagihan->jenisIuran->nama ?? ''),
            ]);

            $tagihan->update([
                'status' => 'lunas',
                'tanggal_bayar' => $tanggalBayar,
                'pembayaran_id' => $pembayaran->id,
            ]);

            return $tagihan->load(['rumah', 'penghuni', 'jenisIuran', 'pembayaran']);
        });
    }

    public function batalBayar($id)
    {
        $tagihan = tr_tagihan::find($id);
        if (!$tagihan) {
            return null;
        }

        return DB::transaction(function () use ($tagihan) {
            $pembayaranId = $tagihan->pembayaran_id;

            $tagihan->update([
                'status' => 'belum_lunas',
                'tanggal_bayar' => null,
                'pembayaran_id' => null,
            ]);

            if ($pembayaranId) {
                tr_pembayaran::find($pembayaranId)?->delete();
            }

            return $tagihan->load(['rumah', 'penghuni', 'jenisIuran']);
        });
    }

    public function deleteTagihan($id)
    {
        $tagihan = tr_tagihan::find($id);
        if (!$tagihan) {
            return null;
        }

        if ($tagihan->pembayaran_id) {
            throw new \Exception('Tagihan sudah memiliki pembayaran terkait, gunakan batal bayar terlebih dahulu');
        }

        $tagihan->delete();
        return $tagihan;
    }
}
