<?php

namespace App\Services;

use App\Models\mst_penghuni;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class MstPenghuniService
{
    public function createPenghuni(array $body)
    {
        if (isset($body['foto_ktp']) && $body['foto_ktp'] instanceof UploadedFile) {
            $body['foto_ktp'] = $body['foto_ktp']->store('foto-ktp', 'public');
        }

        return mst_penghuni::create($body);
    }

    public function updatePenghuni($id, array $body)
    {
        $data = mst_penghuni::find($id);
        if (!$data) {
            return null;
        }

        if (isset($body['foto_ktp']) && $body['foto_ktp'] instanceof UploadedFile) {
            if ($data->foto_ktp) {
                Storage::disk('public')->delete($data->foto_ktp);
            }
            $body['foto_ktp'] = $body['foto_ktp']->store('foto-ktp', 'public');
        }

        $data->update($body);
        return $data;
    }

    public function deletePenghuni($id)
    {
        $data = mst_penghuni::find($id);
        if (!$data) {
            return null;
        }

        if ($data->foto_ktp) {
            Storage::disk('public')->delete($data->foto_ktp);
        }

        $data->delete();
        return $data;
    }
}