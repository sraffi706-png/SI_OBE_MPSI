<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CplSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cpls = [];
        for ($i = 1; $i <= 14; $i++) {
            $cpls[] = [
                'kode_cpl' => 'CPL' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'kategori' => $i <= 6 ? 'Sikap' : ($i <= 10 ? 'Keterampilan Umum' : 'Keterampilan Khusus'),
                'referensi_sndikti' => 'SN-DIKTI-' . $i,
                'deskripsi' => 'Deskripsi untuk CPL' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'status' => true,
            ];
        }

        foreach ($cpls as $cpl) {
            \App\Models\Cpl::firstOrCreate(['kode_cpl' => $cpl['kode_cpl']], $cpl);
        }
    }
}
