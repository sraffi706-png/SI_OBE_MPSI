<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfilLulusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $profilLulusans = [
            [
                'kode_pl' => 'PL1',
                'nama_pl' => 'Profil Lulusan 1',
                'deskripsi' => 'Deskripsi Profil Lulusan 1',
                'status' => true,
            ],
            [
                'kode_pl' => 'PL2',
                'nama_pl' => 'Profil Lulusan 2',
                'deskripsi' => 'Deskripsi Profil Lulusan 2',
                'status' => true,
            ],
            [
                'kode_pl' => 'PL3',
                'nama_pl' => 'Profil Lulusan 3',
                'deskripsi' => 'Deskripsi Profil Lulusan 3',
                'status' => true,
            ],
            [
                'kode_pl' => 'PL4',
                'nama_pl' => 'Profil Lulusan 4',
                'deskripsi' => 'Deskripsi Profil Lulusan 4',
                'status' => true,
            ],
            [
                'kode_pl' => 'PL5',
                'nama_pl' => 'Profil Lulusan 5',
                'deskripsi' => 'Deskripsi Profil Lulusan 5',
                'status' => true,
            ],
        ];

        foreach ($profilLulusans as $pl) {
            \App\Models\ProfilLulusan::firstOrCreate(['kode_pl' => $pl['kode_pl']], $pl);
        }
    }
}
