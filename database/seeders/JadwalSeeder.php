<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class JadwalSeeder extends Seeder
{
   
    public function run(): void
    {
         $faker = Faker::create('id_ID');

        $matakuliah = DB::table('matakuliah')->get();
        $dosen = DB::table('dosen')->get();

        foreach ($matakuliah as $mk) {

            DB::table('jadwal')->insert([
                'kode_mk' => $mk->kode_mk,
                'nidn' => $dosen->random()->nidn,
                'kelas' => strtoupper($faker->randomLetter),
                'hari' => $faker->dayOfWeek,
                'jam' => now(),
            ]);

        }
    }
}
