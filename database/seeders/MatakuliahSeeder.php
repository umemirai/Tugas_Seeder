<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatakuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('matakuliah')->insert([
            [
                'kode_mk' => 'IF0001',
                'nama_mk' => 'Pengolahan Citra',
                'sks' => 3,
            ],
            [
                'kode_mk' => 'IF0002',
                'nama_mk' => 'Pemrograman Web 2',
                'sks' => 3,
            ],
            [
                'kode_mk' => 'IF0003',
                'nama_mk' => 'Computer Vision',
                'sks' => 3,
            ],
            [
                'kode_mk' => 'IF0004',
                'nama_mk' => 'Implementasi dan Testing',
                'sks' => 2,
            ],
            [
                'kode_mk' => 'IF0005',
                'nama_mk' => 'Pemrograman Gim',
                'sks' => 3,
            ],
            [
                'kode_mk' => 'IF0006',
                'nama_mk' => 'Machine Learning',
                'sks' => 3,
            ],
        

        ]);
    }
}
