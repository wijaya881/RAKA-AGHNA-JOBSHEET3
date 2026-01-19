<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Siswa::create([
            'nisn' => '0012345678',
            'nama_siswa' => 'Budi Santoso',
            'jenis_kelamin' => 'L',
            'kelas_id' => 1
        ]);
        \App\Models\Siswa::create([
            'nisn' => '0012345679',
            'nama_siswa' => 'Siti Aminah',
            'jenis_kelamin' => 'P',
            'kelas_id' => 1
        ]);
    }
}
