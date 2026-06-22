<div>
    <!-- Header Section -->
    <div class="mb-4">
        <h1 class="text-lg font-semibold text-gray-800">Pengaturan</h1>
        <p class="text-gray-500 text-sm">Kelola identitas institusi dan konfigurasi dokumen kurikulum.</p>
    </div>

    @if (session('message'))
        <div class="mb-4 p-3 bg-green-50 text-green-700 rounded-lg border border-green-200 text-sm flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
            </svg>
            {{ session('message') }}
        </div>
    @endif

    <!-- Form Settings -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <!-- Section: Informasi Institusi -->
        <div class="p-5 border-b border-gray-200">
            <h2 class="text-sm font-semibold text-gray-800 mb-4 flex items-center gap-2">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4m1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                Informasi Institusi
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <!-- Logo Upload -->
                <div class="lg:col-span-4">
                    <label class="block text-xs font-medium text-gray-700 mb-2">Logo Universitas</label>
                    <div class="w-full h-48 bg-gray-50 border-2 border-dashed border-gray-300 rounded-xl flex flex-col items-center justify-center text-center p-4 cursor-pointer hover:border-purple-400 hover:bg-purple-50 transition-all overflow-hidden">
                        <input type="file" wire:model="logo" id="logo" class="hidden" accept="image/*" onchange="previewLogo(event)">
                        <label for="logo" class="cursor-pointer w-full h-full flex flex-col items-center justify-center" id="logo-label">
                            @if($existingLogoPath)
                                <img src="{{ asset('storage/' . $existingLogoPath) }}" alt="Logo Universitas" class="h-full w-full object-contain" id="logo-preview">
                            @else
                                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mb-3" id="logo-placeholder">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Klik untuk upload</span>
                                <span class="text-xs text-gray-500 mt-1">SVG, PNG, JPG (Max. 2MB)</span>
                            @endif
                        </label>
                    </div>
                </div>
                
                <!-- Script Preview -->
                <script>
                function previewLogo(event) {
                    const file = event.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const label = document.getElementById('logo-label');
                            label.innerHTML = '<img src="' + e.target.result + '" alt="Preview Logo" class="h-full w-full object-contain" id="logo-preview">';
                        };
                        reader.readAsDataURL(file);
                    }
                }
                </script>

                <!-- Form Fields -->
                <div class="lg:col-span-8 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Universitas</label>
                            <input type="text" wire:model="namaUniversitas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Nama Fakultas</label>
                            <input type="text" wire:model="namaFakultas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Alamat Lengkap</label>
                        <textarea wire:model="alamatLengkap" rows="2" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm resize-none"></textarea>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Email Resmi</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </span>
                                <input type="email" wire:model="emailResmi" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Website</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                    </svg>
                                </span>
                                <input type="url" wire:model="website" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Nomor Telepon</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                    </svg>
                                </span>
                                <input type="tel" wire:model="nomorTelepon" class="w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                            </div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Program Studi</label>
                            <input type="text" wire:model="namaProdi" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 mb-1.5">Akreditasi Institusi</label>
                            <select wire:model="akreditasiInstitusi" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm bg-white">
                                <option value="Unggul">Unggul</option>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section: Format & Integrasi -->
        <div class="p-5 border-b border-gray-200">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <!-- Format Laporan PDF -->
                <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                    <button type="button" wire:click="showFormatLaporan = !showFormatLaporan" class="w-full p-4 flex items-start justify-between text-left hover:bg-gray-100/50 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-sm">Format Laporan PDF</h3>
                                <p class="text-xs text-gray-500 mt-1">Atur tata letak header dan footer otomatis untuk dokumen kurikulum yang dihasilkan.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 bg-green-100 text-green-700 text-[10px] font-semibold rounded-full uppercase tracking-wider">AUTOMATED</span>
                            <svg class="w-5 h-5 text-gray-400 transition-transform duration-200 {{ $showFormatLaporan ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>

                    @if($showFormatLaporan)
                        <div class="px-4 pb-4 space-y-3 border-t border-gray-200 pt-4">
                            <div class="grid grid-cols-1 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Header Dokumen</label>
                                    <input type="text" wire:model="headerDokumen" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Footer Dokumen</label>
                                    <input type="text" wire:model="footerDokumen" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Ukuran Kertas</label>
                                        <select wire:model="ukuranKertas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm bg-white">
                                            <option value="a4">A4</option>
                                            <option value="letter">Letter</option>
                                            <option value="legal">Legal</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Orientasi</label>
                                        <select wire:model="orientasiKertas" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm bg-white">
                                            <option value="portrait">Portrait</option>
                                            <option value="landscape">Landscape</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="grid grid-cols-1 gap-2">
                                    <div class="flex items-center justify-between">
                                        <label class="text-xs font-medium text-gray-700">Tampilkan Nomor Halaman</label>
                                        <input type="checkbox" wire:model="tampilkanNomorHalaman" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <label class="text-xs font-medium text-gray-700">Tampilkan Tanggal</label>
                                        <input type="checkbox" wire:model="tampilkanTanggal" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Integrasi SIAKAD -->
                <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden">
                    <button type="button" wire:click="showIntegrasiSiakad = !showIntegrasiSiakad" class="w-full p-4 flex items-start justify-between text-left hover:bg-gray-100/50 transition-all">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-800 text-sm">Integrasi SIAKAD</h3>
                                <p class="text-xs text-gray-500 mt-1">Hubungkan data mata kuliah dan dosen langsung dari Sistem Informasi Akademik.</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 {{ $statusIntegrasiSiakad === 'active' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }} text-[10px] font-semibold rounded-full uppercase tracking-wider">{{ $statusIntegrasiSiakad === 'active' ? 'ACTIVE' : 'INACTIVE' }}</span>
                            <svg class="w-5 h-5 text-gray-400 transition-transform duration-200 {{ $showIntegrasiSiakad ? 'rotate-180' : '' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </button>

                    @if($showIntegrasiSiakad)
                        <div class="px-4 pb-4 space-y-3 border-t border-gray-200 pt-4">
                            <div class="grid grid-cols-1 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">API URL SIAKAD</label>
                                    <input type="url" wire:model="apiUrlSiakad" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm" placeholder="https://siakad.example.com/api">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1.5">API Key</label>
                                    <input type="password" wire:model="apiKeySiakad" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm" placeholder="••••••••••••">
                                </div>
                                <div class="grid grid-cols-2 gap-3">
                                    <div class="flex items-center justify-between p-2">
                                        <label class="text-xs font-medium text-gray-700">Sinkronisasi Otomatis</label>
                                        <input type="checkbox" wire:model="sinkronisasiOtomatis" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-gray-700 mb-1.5">Interval (jam)</label>
                                        <select wire:model="intervalSinkronisasi" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:border-purple-500 focus:ring-1 focus:ring-purple-500 outline-none text-sm bg-white">
                                            <option value="1">1 jam</option>
                                            <option value="6">6 jam</option>
                                            <option value="24">24 jam</option>
                                        </select>
                                    </div>
                                </div>
                                <button type="button" wire:click="testConnection" class="w-full px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium rounded-lg transition-colors">
                                    Uji Koneksi
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Footer Action -->
        <div class="p-5 bg-gray-50 flex items-center justify-between">
            <span class="text-xs text-gray-500 flex items-center gap-1.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Terakhir diperbarui: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB
            </span>
            <div class="flex items-center gap-3">
                <button type="button" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-200 rounded-lg transition-colors">
                    Batalkan
                </button>
                <button type="button" wire:click="save" class="px-5 py-2 text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 rounded-lg shadow-sm shadow-purple-500/20 transition-colors flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>
