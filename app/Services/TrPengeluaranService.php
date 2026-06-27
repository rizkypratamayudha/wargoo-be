<?php

namespace App\Services;

use App\Models\tr_pengeluaran;
use Illuminate\Http\Request;

class TrPengeluaranService
{
    public function index(Request $request)
    {
        return tr_pengeluaran::query()
            ->with(['kategoriPengeluaran', 'user'])
            ->when($request->search, function ($query, $search) {
                $query->where('deskripsi', 'LIKE', "%{$search}%");
            })
            ->when($request->kategori_id, function ($query, $kategori_id) {
                $query->where('kategori_pengeluaran_id', $kategori_id);
            })
            ->when($request->tanggal_awal, function ($query, $tanggal_awal) {
                $query->where('tanggal', '>=', $tanggal_awal);
            })
            ->when($request->tanggal_akhir, function ($query, $tanggal_akhir) {
                $query->where('tanggal', '<=', $tanggal_akhir);
            })
            ->latest('tanggal')
            ->latest()
            ->paginate(10);
    }

    public function show($id)
    {
        return tr_pengeluaran::with(['kategoriPengeluaran', 'user'])->find($id);
    }

    public function create(array $data)
    {
        $data['dicatat_oleh'] = auth()->id();
        return tr_pengeluaran::create($data);
    }

    public function update($id, array $data)
    {
        $pengeluaran = tr_pengeluaran::find($id);
        if (!$pengeluaran) {
            return null;
        }
        $pengeluaran->update($data);
        return $pengeluaran;
    }

    public function delete($id)
    {
        $pengeluaran = tr_pengeluaran::find($id);
        if (!$pengeluaran) {
            return null;
        }
        $pengeluaran->delete();
        return $pengeluaran;
    }
}
