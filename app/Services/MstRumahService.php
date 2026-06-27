<?php

namespace App\Services;

use App\Models\mst_rumah;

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

        $data->delete();
        return $data;
    }
}