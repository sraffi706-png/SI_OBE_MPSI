<div>
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Dokumen Kurikulum</h1>
        <p class="text-gray-500 text-sm">Generate dan download dokumen kurikulum lengkap.</p>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-xl p-6 border border-gray-100 shadow-sm">
        <div class="text-center py-10">
            <div class="w-20 h-20 bg-purple-100 rounded-xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">Dokumen Kurikulum</h3>
            <p class="text-gray-500 text-sm mb-6">
                Klik tombol di bawah untuk mendownload dokumen kurikulum lengkap yang berisi Profil Lulusan, CPL, Bahan Kajian, dan Mata Kuliah.
            </p>
            <button wire:click="generatePdf" class="inline-flex items-center gap-2 px-6 py-3 bg-purple-600 text-white rounded-lg text-sm font-medium hover:bg-purple-700 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Generate & Download PDF
            </button>
        </div>
    </div>
</div>
