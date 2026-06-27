<?php

namespace App\Services;

use App\Models\mst_kategori_pengeluaran;
use App\Models\tr_pengeluaran;

class MstKategoriPengeluaranService
{
    public function create(array $body)
    {
        return mst_kategori_pengeluaran::create($body);
    }

    public function update(int $id, array $body)
    {
        $data = mst_kategori_pengeluaran::find($id);
        if (!$data) {
            return null;
        }
        $data->update($body);
        return $data;
    }

    public function delete(int $id)
    {
        $data = mst_kategori_pengeluaran::find($id);
        if (!$data) {
            return null;
        }

        $hasPengeluaran = tr_pengeluaran::where('kategori_pengeluaran_id', $id)->exists();
        if ($hasPengeluaran) {
            throw new \Exception('Kategori pengeluaran masih memiliki data pengeluaran terkait');
        }

        $data->delete();
        return $data;
    }
}