<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KRSSeeder extends Seeder
{
    
    public function run(): void
    {
         $mahasiswa = DB::table('mahasiswa')->get();
        $matakuliah = DB::table('matakuliah')->get();

        foreach ($mahasiswa as $mhs) {

            $mk = $matakuliah->random();

            DB::table('krs')->insert([
                'npm' => $mhs->npm,
                'kode_mk' => $mk->kode_mk,
            ]);

        }
    }
}
