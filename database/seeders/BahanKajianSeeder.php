<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BahanKajianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bahanKajians = [
            ['kode_bk' => 'BK01', 'nama_bk' => 'Foundation of Information Systems', 'deskripsi' => 'Dasar-dasar sistem informasi'],
            ['kode_bk' => 'BK02', 'nama_bk' => 'Data Information Management', 'deskripsi' => 'Manajemen data dan informasi'],
            ['kode_bk' => 'BK03', 'nama_bk' => 'Infrastructure', 'deskripsi' => 'Infrastruktur teknologi informasi'],
            ['kode_bk' => 'BK04', 'nama_bk' => 'Business Processes', 'deskripsi' => 'Proses bisnis'],
            ['kode_bk' => 'BK05', 'nama_bk' => 'Information Systems Development', 'deskripsi' => 'Pengembangan sistem informasi'],
            ['kode_bk' => 'BK06', 'nama_bk' => 'Information Systems Security and Privacy', 'deskripsi' => 'Keamanan dan privasi sistem informasi'],
            ['kode_bk' => 'BK07', 'nama_bk' => 'IT Governance and Management', 'deskripsi' => 'Tata kelola dan manajemen TI'],
            ['kode_bk' => 'BK08', 'nama_bk' => 'Data Analytics', 'deskripsi' => 'Analitik data'],
            ['kode_bk' => 'BK09', 'nama_bk' => 'Enterprise Systems', 'deskripsi' => 'Sistem enterprise'],
            ['kode_bk' => 'BK10', 'nama_bk' => 'IS Strategy and Management', 'deskripsi' => 'Strategi dan manajemen SI'],
            ['kode_bk' => 'BK11', 'nama_bk' => 'Human-Centered Computing', 'deskripsi' => 'Komputasi berpusat pada manusia'],
            ['kode_bk' => 'BK12', 'nama_bk' => 'Ethics and Professional Responsibility', 'deskripsi' => 'Etika dan tanggung jawab profesional'],
            ['kode_bk' => 'BK13', 'nama_bk' => 'Programming Fundamentals', 'deskripsi' => 'Dasar-dasar pemrograman'],
            ['kode_bk' => 'BK14', 'nama_bk' => 'Database Systems', 'deskripsi' => 'Sistem basis data'],
            ['kode_bk' => 'BK15', 'nama_bk' => 'Computer Networks', 'deskripsi' => 'Jaringan komputer'],
            ['kode_bk' => 'BK16', 'nama_bk' => 'Web Technologies', 'deskripsi' => 'Teknologi web'],
            ['kode_bk' => 'BK17', 'nama_bk' => 'Software Engineering', 'deskripsi' => 'Rekayasa perangkat lunak'],
            ['kode_bk' => 'BK18', 'nama_bk' => 'Artificial Intelligence', 'deskripsi' => 'Kecerdasan buatan'],
            ['kode_bk' => 'BK19', 'nama_bk' => 'Cloud Computing', 'deskripsi' => 'Komputasi awan'],
            ['kode_bk' => 'BK20', 'nama_bk' => 'Project Management', 'deskripsi' => 'Manajemen proyek'],
            ['kode_bk' => 'BK21', 'nama_bk' => 'Digital Business', 'deskripsi' => 'Bisnis digital'],
        ];

        foreach ($bahanKajians as $bk) {
            \App\Models\BahanKajian::firstOrCreate(['kode_bk' => $bk['kode_bk']], $bk);
        }
    }
}
