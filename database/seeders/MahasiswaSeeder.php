<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('mahasiswas')->insert([
            'nama' => 'Rizky Baruna',
            'npm' => '2310631170115',
            'prodi' => 'Teknik Informatika',
            'fakultas' => 'Fakultas Ilmu Komputer',
            'semester' => '5',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}