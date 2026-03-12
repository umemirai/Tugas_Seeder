<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;


class DosenSeeder extends Seeder
{
   
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i=0; $i<5; $i++){
            DB::table('dosen')->insert([
                'nidn' => rand(1111111111,9999999999),
                'nama' => $faker->name(),
            ]);
        }
    }
}
