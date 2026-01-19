<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\Nilai::create([
            'siswa_id' => 1,
            'mata_pelajaran' => 'Pemrograman Web',
            'skor' => 90
        ]);
        \App\Models\Nilai::create([
            'siswa_id' => 2,
            'mata_pelajaran' => 'Pemrograman Web',
            'skor' => 85
        ]);
    }
}
