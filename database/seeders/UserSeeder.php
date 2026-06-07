<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'nama' => 'Rafi Annur',
                'npm' => '2407051025',
                'kelas_id' => Kelas::where('nama_kelas', 'MI')->first()->id
            ]
        ];

        foreach ($users as $user) {
            UserModel::create($user);
        }
    }
} 