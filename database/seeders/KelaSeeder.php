<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\kelas;
class KelaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Kelas::create ([
            'nama_kelas' => 'XI RPL 1',
            'jurusan' => "Rekayasa Perangkat Lunak",
        ] );
    }
}
