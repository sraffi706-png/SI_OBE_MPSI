<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mataKuliahs = [
            ['kode_mk' => 'TI101', 'nama_mk' => 'Pengantar Teknologi Informasi', 'sks' => 3, 'semester' => 1, 'jenis' => 'Teori'],
            ['kode_mk' => 'TI102', 'nama_mk' => 'Logika dan Algoritma', 'sks' => 3, 'semester' => 1, 'jenis' => 'Teori/Praktikum'],
            ['kode_mk' => 'TI103', 'nama_mk' => 'Pemrograman Dasar', 'sks' => 4, 'semester' => 2, 'jenis' => 'Teori/Praktikum'],
            ['kode_mk' => 'TI104', 'nama_mk' => 'Basis Data', 'sks' => 4, 'semester' => 2, 'jenis' => 'Teori/Praktikum'],
            ['kode_mk' => 'TI201', 'nama_mk' => 'Struktur Data', 'sks' => 3, 'semester' => 3, 'jenis' => 'Teori/Praktikum'],
            ['kode_mk' => 'TI202', 'nama_mk' => 'Sistem Operasi', 'sks' => 3, 'semester' => 3, 'jenis' => 'Teori/Praktikum'],
            ['kode_mk' => 'TI203', 'nama_mk' => 'Jaringan Komputer', 'sks' => 3, 'semester' => 4, 'jenis' => 'Teori/Praktikum'],
            ['kode_mk' => 'TI204', 'nama_mk' => 'Pemrograman Web', 'sks' => 4, 'semester' => 4, 'jenis' => 'Teori/Praktikum'],
            ['kode_mk' => 'TI301', 'nama_mk' => 'Rekayasa Perangkat Lunak', 'sks' => 3, 'semester' => 5, 'jenis' => 'Teori'],
            ['kode_mk' => 'TI302', 'nama_mk' => 'Analisis dan Desain Sistem', 'sks' => 3, 'semester' => 5, 'jenis' => 'Teori'],
        ];

        foreach ($mataKuliahs as $mk) {
            \App\Models\MataKuliah::firstOrCreate(['kode_mk' => $mk['kode_mk']], $mk);
        }
    }
}
