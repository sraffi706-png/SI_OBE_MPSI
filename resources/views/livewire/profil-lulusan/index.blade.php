<div>
    <!-- Header Section -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Profil Lulusan (PL)</h1>
        <p class="text-gray-500 text-sm">Kemampuan dan kompetensi yang harus dimiliki oleh Calon Pembelajaran Lulusan.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                    <span class="text-purple-600 font-bold">PL</span>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">{{ count($profilLulusans) }}</h3>
                    <p class="text-xs text-gray-500">Total Profil Lulusan</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                    <span class="text-blue-600 font-bold">22</span>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">22</h3>
                    <p class="text-xs text-gray-500">Total Mata Kuliah Terkait</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                    <span class="text-orange-600 font-bold">3.4</span>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">3.4</h3>
                    <p class="text-xs text-gray-500">Avg. CPL, PL, BK</p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl p-4 border border-gray-100 shadow-sm">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                    <span class="text-green-600 font-bold">✓</span>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Synced</h3>
                    <p class="text-xs text-gray-500">Data Terkini</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div class="flex items-center gap-2">
            <button class="px-3 py-1.5 text-xs font-semibold rounded-full bg-purple-100 text-purple-700 border border-purple-200">Semua</button>
            <button class="px-3 py-1.5 text-xs font-semibold rounded-full text-gray-600 hover:bg-gray-100">Aktif</button>
            <button class="px-3 py-1.5 text-xs font-semibold rounded-full text-gray-600 hover:bg-gray-100">Nonaktif</button>
            <button class="px-3 py-1.5 text-xs font-semibold rounded-full text-gray-600 hover:bg-gray-100">Draf</button>
        </div>
        <div class="flex items-center gap-2">
            <button wire:click="exportPdf" class="flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-gray-700 border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                </svg>
                Export
            </button>
            <button wire:click="create" class="flex items-center gap-1.5 px-4 py-1.5 text-xs font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-lg transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Profil Lulusan
            </button>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-4 gap-3">
        <div class="relative w-full md:w-1/3">
            <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0a7 7 0 0114 0z"></path>
            </svg>
            <input type="text" wire:model.live="search" placeholder="Kode PL, nama, atau deskripsi..." class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:bg-white focus:border-primary-500 focus:ring-primary-500">
        </div>
        <div class="flex items-center gap-2">
            <span class="text-xs text-gray-500">Filter:</span>
            <select class="text-xs border border-gray-200 rounded-lg px-2 py-1.5 bg-gray-50">
                <option>Semua</option>
            </select>
        </div>
    </div>

    <!-- PL List -->
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden mb-6">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left text-xs font-semibold text-gray-600 uppercase px-4 py-3">KODE PL</th>
                        <th class="text-left text-xs font-semibold text-gray-600 uppercase px-4 py-3">NAMA PL</th>
                        <th class="text-left text-xs font-semibold text-gray-600 uppercase px-4 py-3">DESKRIPSI</th>
                        <th class="text-center text-xs font-semibold text-gray-600 uppercase px-4 py-3">CPL TERKAT</th>
                        <th class="text-center text-xs font-semibold text-gray-600 uppercase px-4 py-3">STATUS</th>
                        <th class="text-right text-xs font-semibold text-gray-600 uppercase px-4 py-3">AKSI</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($profilLulusans as $pl)
                        <tr class="hover:bg-gray-50 transition-all">
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center text-purple-600 font-bold text-xs">{{ substr($pl->kode_pl, -1) }}</div>
                                    <span class="text-sm font-semibold text-gray-800">{{ $pl->kode_pl }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-sm font-medium text-gray-900">{{ $pl->nama_pl }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <span class="text-xs text-gray-500 line-clamp-2">{{ $pl->deskripsi }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center gap-1">
                                    <span class="w-5 h-5 bg-purple-200 rounded-full text-purple-700 text-[8px] flex items-center justify-center font-bold">01</span>
                                    <span class="w-5 h-5 bg-purple-200 rounded-full text-purple-700 text-[8px] flex items-center justify-center font-bold">02</span>
                                    <span class="w-5 h-5 bg-purple-100 rounded-full text-purple-400 text-[8px] flex items-center justify-center font-bold">+2</span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $pl->status ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $pl->status ? 'Aktif' : 'Draf' }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <button wire:click="edit({{ $pl->id }})" class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </button>
                                    <button class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                        </svg>
                                    </button>
                                    <button class="p-1.5 text-gray-500 hover:bg-gray-100 rounded-lg transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2a1 1 0 010 2zm0 7a1 1 0 110-2a1 1 0 010 2zm0 7a1 1 0 110-2a1 1 0 010 2z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 py-4 border-t border-gray-100 flex items-center justify-between">
            <div class="text-xs text-gray-500">Menampilkan {{ $profilLulusans->firstItem() }} - {{ $profilLulusans->lastItem() }} dari {{ $profilLulusans->total() }}</div>
            <div class="flex items-center gap-1">
                {{ $profilLulusans->links() }}
            </div>
        </div>
    </div>

    <!-- Preview Section -->
    <div class="bg-gradient-to-r from-purple-50 to-primary-50 rounded-xl p-6 border border-primary-100">
        <h4 class="font-semibold text-sm text-gray-700 mb-4">Preview Pemetaan CPL - BK</h4>
        <div class="flex items-center gap-3 overflow-x-auto pb-2">
            @foreach(['PL-01', 'PL-02', 'PL-03', 'PL-04', 'PL-05', 'PL-06', 'PL-07'] as $code)
                <div class="flex flex-col items-center min-w-[70px]">
                    <div class="w-8 h-8 bg-white rounded-full border-2 {{ $code === 'PL-02' ? 'border-primary-500 bg-primary-500' : 'border-gray-200' }} flex items-center justify-center text-[8px] font-semibold {{ $code === 'PL-02' ? 'text-white' : 'text-gray-600' }}">
                        {{ substr($code, -2) }}
                    </div>
                    <span class="text-[10px] text-gray-500 mt-1">{{ $code }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <!-- Modal -->
    @if($isModalOpen)
        <div class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center" wire:click.self="closeModal">
            <div class="bg-white rounded-2xl w-full max-w-lg mx-4 shadow-xl">
                <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900">{{ $profilLulusanId ? 'Edit Profil Lulusan' : 'Tambah Profil Lulusan' }}</h3>
                    <button wire:click="closeModal" class="p-1.5 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-lg transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <form wire:submit="store">
                    <div class="p-6 space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Kode PL</label>
                            <input type="text" wire:model="kode_pl" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-primary-500 focus:ring-primary-500">
                            @error('kode_pl') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Profil Lulusan</label>
                            <input type="text" wire:model="nama_pl" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-primary-500 focus:ring-primary-500">
                            @error('nama_pl') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
                            <textarea wire:model="deskripsi" rows="3" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-primary-500 focus:ring-primary-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                            <select wire:model="status" class="w-full px-4 py-2 border border-gray-200 rounded-xl text-sm focus:border-primary-500 focus:ring-primary-500">
                                <option value="1">Aktif</option>
                                <option value="0">Draf</option>
                            </select>
                        </div>
                    </div>
                    <div class="p-6 border-t border-gray-100 flex justify-end gap-3">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 rounded-xl transition-all">Batal</button>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 rounded-xl transition-all">
                            {{ $profilLulusanId ? 'Simpan Perubahan' : 'Simpan Profil Lulusan' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
