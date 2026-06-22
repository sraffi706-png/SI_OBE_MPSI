<?php

namespace App\Livewire\Dokumen;

use App\Models\BahanKajian;
use App\Models\Cpl;
use App\Models\MataKuliah;
use App\Models\ProfilLulusan;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('components.app-layout')]
class Index extends Component
{
    /**
     * Helper: Convert Image to Base64 for PDF
     */
    private function imageToBase64($path)
    {
        if (!$path) return null;
        
        $fullPath = public_path('storage/' . $path);
        
        if (!file_exists($fullPath)) return null;
        
        $imageData = file_get_contents($fullPath);
        $mimeType = mime_content_type($fullPath);
        
        return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
    }

    public function generatePdf()
    {
        // Ambil semua data dari Settings
        $settings = [
            'namaUniversitas' => Setting::get('nama_universitas', 'Universitas Teknologi Pendidikan Indonesia'),
            'namaFakultas' => Setting::get('nama_fakultas', 'Fakultas Ilmu Komputer dan Teknologi Informasi'),
            'namaProdi' => Setting::get('nama_prodi', 'Pendidikan Teknologi Informasi'),
            'alamatLengkap' => Setting::get('alamat_lengkap', 'Jl. Pendidikan No. 123, Jakarta'),
            'emailResmi' => Setting::get('email_resmi', 'info@universitas.ac.id'),
            'website' => Setting::get('website', 'https://universitas.ac.id'),
            'nomorTelepon' => Setting::get('nomor_telepon', '+62 21 123456'),
            'akreditasiInstitusi' => Setting::get('akreditasi_institusi', 'Unggul'),
            'headerDokumen' => Setting::get('header_dokumen', 'DOKUMEN KURIKULUM'),
            'ukuranKertas' => Setting::get('ukuran_kertas', 'a4'),
            'orientasiKertas' => Setting::get('orientasi_kertas', 'portrait'),
        ];

        // Convert Logo ke Base64 (PASTI BERFUNGSI DI PDF!)
        $logoBase64 = $this->imageToBase64(Setting::get('logo_path'));

        // Ambil data kurikulum
        $profilLulusans = ProfilLulusan::all();
        $cpls = Cpl::with('profilLulusans')->get();
        $bahanKajians = BahanKajian::with('cpls')->get();
        $mataKuliahs = MataKuliah::with('cpmks.cpls')->get();

        // Generate PDF dengan Konfigurasi Lengkap
        $pdf = Pdf::loadView('exports.kurikulum', array_merge($settings, [
            'profilLulusans' => $profilLulusans,
            'cpls' => $cpls,
            'bahanKajians' => $bahanKajians,
            'mataKuliahs' => $mataKuliahs,
            'logoBase64' => $logoBase64,
        ]))
        ->setPaper($settings['ukuranKertas'], $settings['orientasiKertas'])
        ->setOption('isRemoteEnabled', true)
        ->setOption('isHtml5ParserEnabled', true)
        ->setOption('isPhpEnabled', true)
        ->setOption('dpi', 300);

        return response()->streamDownload(fn() => print($pdf->output()), 'dokumen-kurikulum.pdf');
    }

    public function render()
    {
        return view('livewire.dokumen.index');
    }
}
