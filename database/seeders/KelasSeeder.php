<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder

{
    public function run(): void
    {
        DB::table('kelas')->insert([
            [
                'nama_kelas' => 'A',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'B',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'SI',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'nama_kelas' => 'MI',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
} 