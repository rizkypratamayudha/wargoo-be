<?php

namespace App\Services;

use App\Models\tr_pembayaran;
use Illuminate\Http\Request;

class TrPembayaranService
{
    public function index(Request $request)
    {
        return tr_pembayaran::query()
            ->with(['rumah', 'penghuni', 'user', 'tagihan.jenisIuran'])
            ->when($request->search, function ($query, $search) {
                $query->whereHas('rumah', function ($q) use ($search) {
                    $q->where('nomor_rumah', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('penghuni', function ($q) use ($search) {
                    $q->where('nama_lengkap', 'LIKE', "%{$search}%");
                });
            })
            ->when($request->tanggal_awal, function ($query, $tanggal_awal) {
                $query->where('tanggal_bayar', '>=', $tanggal_awal);
            })
            ->when($request->tanggal_akhir, function ($query, $tanggal_akhir) {
                $query->where('tanggal_bayar', '<=', $tanggal_akhir);
            })
            ->latest('tanggal_bayar')
            ->latest()
            ->paginate(10);
    }

    public function show($id)
    {
        return tr_pembayaran::with(['rumah', 'penghuni', 'user', 'tagihan.jenisIuran'])->find($id);
    }
}
