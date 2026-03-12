<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $faker = Faker::create('id_ID');

        $dosen = DB::table('dosen')->get();

        for ($i = 0; $i < 10; $i++) {

            DB::table('mahasiswa')->insert([
                'npm' => '55201' . $faker->unique()->numerify('#####'),
                'nidn' => $dosen->random()->nidn,
                'nama' => $faker->name,
            ]);

        }
    }
}