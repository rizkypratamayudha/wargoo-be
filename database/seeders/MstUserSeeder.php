<?php

namespace Database\Seeders;

use App\Models\mst_user;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MstUserSeeder extends Seeder
{
    public function run(): void
    {
        mst_user::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );
    }
}
