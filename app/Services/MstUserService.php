<?php

namespace App\Services;

use App\Models\mst_user;
use Illuminate\Support\Facades\Storage;

class MstUserService
{
    public function createUser(array $body)
    {
        if (isset($body["password"])) {
            $body["password"] = bcrypt($body["password"]);
        }

        return mst_user::create($body);
    }

    public function updateUser($id, array $body)
    {
        if (isset($body["password"])) {
            $body["password"] = bcrypt($body["password"]);
        } else {
            unset($body["password"]);
        }
        $user = mst_user::find($id);
        if (!$user) {
            return null;
        }
        $user->update($body);
        return $user;
    }

    public function deleteUser($id)
    {
        $user = mst_user::find($id);
        if (!$user) {
            return null;
        }
        $user->delete();
        return $user;
    }
}