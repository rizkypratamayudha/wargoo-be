<?php

namespace App\Services;

use App\Models\mst_rumah;
use App\Models\tr_rumah_penghuni;
use App\Models\tr_tagihan;

class MstRumahService
{
    public function createRumah(array $body)
    {
        return mst_rumah::create($body);
    }

    public function updateRumah($id, array $body) {
        $data = mst_rumah::find($id);
        if (!$data) {
            return null;
        }

        $data->update($body);
        return $data;
    }

    public function deleteRumah($id) {
        $data = mst_rumah::find($id);
        if (!$data) {
            return null;
        }

        $hasHunian = tr_rumah_penghuni::where('rumah_id', $id)->exists();
        if ($hasHunian) {
            throw new \Exception('Rumah masih memiliki data hunian terkait');
        }

        $hasTagihan = tr_tagihan::where('rumah_id', $id)->exists();
        if ($hasTagihan) {
            throw new \Exception('Rumah masih memiliki tagihan terkait');
        }

        $data->delete();
        return $data;
    }
}