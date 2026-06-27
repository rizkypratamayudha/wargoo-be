<?php

namespace App\Services;

use App\Models\mst_penghuni;
use App\Models\tr_rumah_penghuni;
use App\Models\tr_tagihan;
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

        $hasHunian = tr_rumah_penghuni::where('penghuni_id', $id)->exists();
        if ($hasHunian) {
            throw new \Exception('Penghuni masih memiliki data hunian aktif');
        }

        $hasTagihan = tr_tagihan::where('penghuni_id', $id)->exists();
        if ($hasTagihan) {
            throw new \Exception('Penghuni masih memiliki tagihan terkait');
        }

        $fotoPath = $data->foto_ktp;

        $data->delete();

        if ($fotoPath) {
            Storage::disk('public')->delete($fotoPath);
        }

        return $data;
    }
}