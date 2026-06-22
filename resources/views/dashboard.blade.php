<x-app-layout>
    <x-slot name="header">
        {{ __('Curriculum Dashboard') }}
    </x-slot>

    <!-- Header Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <p class="text-gray-500 text-sm">Overview manajemen kurikulum dan outcome-based education</p>
        </div>
        <button class="flex items-center gap-2 bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-xl font-medium transition-all shadow-lg shadow-primary-500/20">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
            </svg>
            Tambah PL
        </button>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Profil Lulusan -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full font-medium">+12%</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-1">5</h3>
            <p class="text-gray-500 text-sm">Profil Lulusan</p>
        </div>

        <!-- CPL Prodi -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-full font-medium">Tetap</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-1">14</h3>
            <p class="text-gray-500 text-sm">CPL Prodi</p>
        </div>

        <!-- Bahan Kajian -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-xs text-red-600 bg-red-50 px-2 py-1 rounded-full font-medium">-5%</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-1">21</h3>
            <p class="text-gray-500 text-sm">Bahan Kajian</p>
        </div>

        <!-- Mata Kuliah -->
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
            <div class="flex items-start justify-between mb-4">
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <span class="text-xs text-green-600 bg-green-50 px-2 py-1 rounded-full font-medium">+3</span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900 mb-1">52</h3>
            <p class="text-gray-500 text-sm">Mata Kuliah</p>
        </div>
    </div>

    <!-- Progress & Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Progress Section -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-semibold text-gray-900">Progress Penyusunan Kurikulum</h3>
                    <div class="flex items-center gap-2">
                        <button class="p-2 text-gray-400 hover:bg-gray-100 rounded-lg transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                        <button class="p-2 text-gray-400 hover:bg-gray-100 rounded-lg transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2M4 10a2 2 0 012-2h2a2 2 0 012 2M4 14a2 2 0 012-2h2a2 2 0 012 2M4 18a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Progress Steps -->
                <div class="flex items-center justify-between mb-8 px-4">
                    @foreach(['PL', 'CPL', 'BK', 'MK', 'CPMK', 'Dokumen'] as $step)
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full bg-primary-600 text-white flex items-center justify-center font-semibold text-sm mb-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                            <span class="text-xs text-gray-600 font-medium">{{ $step }}</span>
                        </div>
                        @if(!$loop->last)
                            <div class="flex-1 h-1 bg-primary-200 mx-2"></div>
                        @endif
                    @endforeach
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="mt-6 bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="font-semibold text-gray-900">Aktivitas Terbaru</h3>
                    <a href="#" class="text-primary-600 text-sm font-medium hover:text-primary-700">Lihat Semua</a>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start gap-4 p-4 bg-purple-50 rounded-xl">
                        <div class="w-8 h-8 bg-purple-600 rounded-lg flex items-center justify-center text-white flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-700">Admin menambahkan <span class="font-semibold">Capaian Pembelajaran (CPL-04)</span></p>
                            <p class="text-xs text-gray-500 mt-1">2 menit yang lalu</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-700">Tim Kurikulum memperbarui <span class="font-semibold">Mapping CPL-PL Semester Ganjil</span></p>
                            <p class="text-xs text-gray-500 mt-1">1 jam yang lalu</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl">
                        <div class="w-8 h-8 bg-green-600 rounded-lg flex items-center justify-center text-white flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-700">Dosen berhasil mengunduh <span class="font-semibold">Dokumen Kurikulum 2024</span> dalam format PDF</p>
                            <p class="text-xs text-gray-500 mt-1">3 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Right -->
        <div class="space-y-6">
            <!-- Ketercapaian Data -->
            <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm">
                <h3 class="font-semibold text-gray-900 mb-6">Ketercapaian Data</h3>

                <div class="space-y-6">
                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Mapping CPL-PL</span>
                            <span class="text-sm font-semibold text-primary-600">88%</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-primary-500 to-primary-700 rounded-full" style="width: 88%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">Bahan Kajian</span>
                            <span class="text-sm font-semibold text-orange-600">65%</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-orange-500 to-orange-700 rounded-full" style="width: 65%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">CPMK dan RPS</span>
                            <span class="text-sm font-semibold text-red-600">40%</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full bg-gradient-to-r from-red-500 to-red-700 rounded-full" style="width: 40%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekomendasi -->
            <div class="bg-gradient-to-br from-purple-50 to-primary-50 rounded-2xl p-6 border border-primary-100">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 bg-primary-600 rounded-xl flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-gray-900">Rekomendasi Sistem</h3>
                </div>
                <p class="text-sm text-gray-600 mb-4">Kurikulum masih kurang 10 mapping CPMK. Segera lengkapi untuk meningkatkan ketercapaian!</p>
                <button class="w-full bg-primary-600 hover:bg-primary-700 text-white py-2.5 rounded-xl font-medium text-sm transition-all">
                    Lengkapi Sekarang
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
