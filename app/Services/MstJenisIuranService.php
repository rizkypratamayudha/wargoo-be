<?php

namespace App\Services;

use App\Models\mst_jenis_iuran;
use App\Models\tr_tagihan;

class MstJenisIuranService
{
    public function createJenisIuran(array $body) {
        return mst_jenis_iuran::create($body);
    }

    public function update($id, array $body) {
        $data = mst_jenis_iuran::find($id);
        if (!$data) {
            return null;
        }
        $data->update($body);
        return $data;
    }

    public function delete($id) {
        $data = mst_jenis_iuran::find($id);
        if (!$data) {
            return null;
        }

        $hasTagihan = tr_tagihan::where('jenis_iuran_id', $id)->exists();
        if ($hasTagihan) {
            throw new \Exception('Jenis iuran masih memiliki tagihan terkait');
        }

        $data->delete();
        return $data;
    }
}