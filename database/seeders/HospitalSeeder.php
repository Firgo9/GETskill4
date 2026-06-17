<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class HospitalSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('spesialis')->insert([
            ['nama_spesialis' => 'Spesialis Jantung'],
            ['nama_spesialis' => 'Spesialis Anak'],
            ['nama_spesialis' => 'Spesialis Bedah'],
        ]);
    }
}
