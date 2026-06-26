<?php

namespace App\Services;

use App\Models\mst_jenis_iuran;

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
        $data->delete();
        return $data;
    }
}