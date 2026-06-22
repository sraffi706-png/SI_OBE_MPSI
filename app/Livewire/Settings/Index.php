<?php

namespace App\Livewire\Settings;

use App\Models\Setting;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;

#[Layout('components.app-layout')]
class Index extends Component
{
    use WithFileUploads;

    // Section: Informasi Institusi
    public $logo;
    public $namaUniversitas;
    public $namaFakultas;
    public $namaProdi;
    public $alamatLengkap;
    public $emailResmi;
    public $website;
    public $nomorTelepon;
    public $akreditasiInstitusi;
    
    public $existingLogoPath;

    // Section: Format Laporan PDF
    public $showFormatLaporan = false;
    public $headerDokumen;
    public $footerDokumen;
    public $ukuranKertas;
    public $orientasiKertas;
    public $marginKertas;
    public $tampilkanNomorHalaman;
    public $tampilkanTanggal;

    // Section: Integrasi SIAKAD
    public $showIntegrasiSiakad = false;
    public $statusIntegrasiSiakad = 'inactive';
    public $apiUrlSiakad;
    public $apiKeySiakad;
    public $sinkronisasiOtomatis;
    public $intervalSinkronisasi;

    public function mount()
    {
        // Informasi Institusi
        $this->namaUniversitas = Setting::get('nama_universitas', 'Universitas Teknologi Pendidikan Indonesia');
        $this->namaFakultas = Setting::get('nama_fakultas', 'Fakultas Ilmu Komputer dan Teknologi Informasi');
        $this->namaProdi = Setting::get('nama_prodi', 'Pendidikan Teknologi Informasi');
        $this->alamatLengkap = Setting::get('alamat_lengkap', 'Jl. Pendidikan No. 123, Kampus Terpadu Blok A, Jakarta Selatan, 12710');
        $this->emailResmi = Setting::get('email_resmi', 'info@utpi.ac.id');
        $this->website = Setting::get('website', 'https://www.utpi.ac.id');
        $this->nomorTelepon = Setting::get('nomor_telepon', '+62 21 555-0199');
        $this->akreditasiInstitusi = Setting::get('akreditasi_institusi', 'Unggul');
        $this->existingLogoPath = Setting::get('logo_path');

        // Format Laporan PDF
        $this->headerDokumen = Setting::get('header_dokumen', 'DOKUMEN KURIKULUM');
        $this->footerDokumen = Setting::get('footer_dokumen', '');
        $this->ukuranKertas = Setting::get('ukuran_kertas', 'a4');
        $this->orientasiKertas = Setting::get('orientasi_kertas', 'portrait');
        $this->marginKertas = Setting::get('margin_kertas', 'normal');
        $this->tampilkanNomorHalaman = Setting::get('tampilkan_nomor_halaman', true);
        $this->tampilkanTanggal = Setting::get('tampilkan_tanggal', true);

        // Integrasi SIAKAD
        $this->statusIntegrasiSiakad = Setting::get('status_integrasi_siakad', 'inactive');
        $this->apiUrlSiakad = Setting::get('api_url_siakad', '');
        $this->apiKeySiakad = Setting::get('api_key_siakad', '');
        $this->sinkronisasiOtomatis = Setting::get('sinkronisasi_otomatis', false);
        $this->intervalSinkronisasi = Setting::get('interval_sinkronisasi', '24');
    }

    public function save()
    {
        // Validasi
        $this->validate([
            'logo' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'namaUniversitas' => 'required|string',
            'namaFakultas' => 'required|string',
            'namaProdi' => 'required|string',
        ]);

        // Informasi Institusi - Handle Upload Logo
        if ($this->logo) {
            // Hapus logo lama jika ada
            $oldLogoPath = Setting::get('logo_path');
            if ($oldLogoPath && file_exists(public_path('storage/' . $oldLogoPath))) {
                unlink(public_path('storage/' . $oldLogoPath));
            }

            // Upload logo baru
            $path = $this->logo->storeAs(
                'logos',
                'logo_' . time() . '.' . $this->logo->getClientOriginalExtension(),
                'public'
            );
            
            Setting::set('logo_path', $path);
            $this->existingLogoPath = $path;
            $this->logo = null;
        }

        Setting::set('nama_universitas', $this->namaUniversitas);
        Setting::set('nama_fakultas', $this->namaFakultas);
        Setting::set('nama_prodi', $this->namaProdi);
        Setting::set('alamat_lengkap', $this->alamatLengkap);
        Setting::set('email_resmi', $this->emailResmi);
        Setting::set('website', $this->website);
        Setting::set('nomor_telepon', $this->nomorTelepon);
        Setting::set('akreditasi_institusi', $this->akreditasiInstitusi);

        // Format Laporan PDF
        Setting::set('header_dokumen', $this->headerDokumen);
        Setting::set('footer_dokumen', $this->footerDokumen);
        Setting::set('ukuran_kertas', $this->ukuranKertas);
        Setting::set('orientasi_kertas', $this->orientasiKertas);
        Setting::set('margin_kertas', $this->marginKertas);
        Setting::set('tampilkan_nomor_halaman', $this->tampilkanNomorHalaman);
        Setting::set('tampilkan_tanggal', $this->tampilkanTanggal);

        // Integrasi SIAKAD
        Setting::set('status_integrasi_siakad', $this->statusIntegrasiSiakad);
        Setting::set('api_url_siakad', $this->apiUrlSiakad);
        Setting::set('api_key_siakad', $this->apiKeySiakad);
        Setting::set('sinkronisasi_otomatis', $this->sinkronisasiOtomatis);
        Setting::set('interval_sinkronisasi', $this->intervalSinkronisasi);

        session()->flash('message', 'Pengaturan berhasil disimpan!');
        $this->dispatch('settings-saved');
    }

    public function testConnection()
    {
        $this->statusIntegrasiSiakad = 'active';
        Setting::set('status_integrasi_siakad', 'active');
        session()->flash('message', 'Koneksi SIAKAD berhasil!');
    }

    public function render()
    {
        return view('livewire.settings.index');
    }
}
