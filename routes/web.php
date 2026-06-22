<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

// Route sementara untuk jalankan migration
Route::get('/run-migration', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate');
        return 'Migration berhasil!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Route sementara untuk jalankan storage:link
Route::get('/run-storage-link', function () {
    try {
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        return 'Storage link berhasil dibuat!';
    } catch (\Exception $e) {
        return 'Error: ' . $e->getMessage();
    }
});

// Route sementara untuk debug setting
Route::get('/debug-setting', function () {
    $logoPath = \App\Models\Setting::get('logo_path');
    $storagePath = $logoPath ? public_path('storage/' . $logoPath) : null;
    $storageExists = $storagePath ? file_exists($storagePath) : false;
    $filesInLogos = \Illuminate\Support\Facades\Storage::disk('public')->files('logos');
    
    $logoBase64 = null;
    if ($storageExists) {
        $logoContent = file_get_contents($storagePath);
        $logoMimeType = mime_content_type($storagePath);
        $logoBase64 = 'data:' . $logoMimeType . ';base64,' . base64_encode($logoContent);
    }
    
    return [
        'logo_path_in_db' => $logoPath,
        'full_storage_path' => $storagePath,
        'file_exists_in_storage' => $storageExists,
        'files_in_logos_folder' => $filesInLogos,
        'logo_base64_preview' => $logoBase64 ? '<img src="' . $logoBase64 . '" style="max-width: 200px; margin-top: 10px;">' : 'Tidak ada logo',
    ];
});

// Route test PDF sederhana
Route::get('/test-pdf-logo', function () {
    $logoPath = \App\Models\Setting::get('logo_path');
    $logoFullPath = $logoPath ? public_path('storage/' . $logoPath) : null;
    
    $html = '<!DOCTYPE html><html><body style="padding: 20px;">';
    $html .= '<h1 style="text-align: center;">Test Logo PDF</h1>';
    
    if ($logoFullPath && file_exists($logoFullPath)) {
        $html .= '<p>File ditemukan: ' . $logoFullPath . '</p>';
        $html .= '<div style="text-align: center;"><img src="' . $logoFullPath . '" style="max-width: 150px; margin-top: 20px;"></div>';
    } else {
        $html .= '<p style="color: red;">File tidak ditemukan atau logo belum diupload.</p>';
    }
    
    $html .= '</body></html>';
    
    return \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)->stream('test-logo.pdf');
});

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('profil-lulusan', \App\Livewire\ProfilLulusan\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('profil-lulusan.index');

Route::get('cpl', \App\Livewire\Cpl\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('cpl.index');

Route::get('mapping/cpl-pl', \App\Livewire\Mapping\CplPl::class)
    ->middleware(['auth', 'verified'])
    ->name('mapping.cpl-pl');

Route::get('bahan-kajian', \App\Livewire\BahanKajian\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('bahan-kajian.index');

Route::get('mapping/cpl-bk', \App\Livewire\Mapping\CplBk::class)
    ->middleware(['auth', 'verified'])
    ->name('mapping.cpl-bk');

Route::get('mata-kuliah', \App\Livewire\MataKuliah\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('mata-kuliah.index');

Route::get('cpmk', \App\Livewire\Cpmk\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('cpmk.index');

Route::get('dokumen', \App\Livewire\Dokumen\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('dokumen.index');

Route::get('settings', \App\Livewire\Settings\Index::class)
    ->middleware(['auth', 'verified'])
    ->name('settings.index');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__.'/auth.php';
