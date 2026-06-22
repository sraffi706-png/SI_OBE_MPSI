<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-2xl font-bold">Mata Kuliah</h2>
                        <div class="space-x-2">
                            <button wire:click="exportExcel" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                                Export Excel
                            </button>
                            <button wire:click="exportPdf" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                                Export PDF
                            </button>
                            <button wire:click="openModal" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Tambah Mata Kuliah
                            </button>
                        </div>
                    </div>

                    @if (session('message'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('message') }}
                        </div>
                    @endif

                    <div class="flex gap-4 mb-4">
                        <input 
                            type="text" 
                            wire:model.live="search" 
                            placeholder="Cari mata kuliah..." 
                            class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                        <select 
                            wire:model.live="filterSemester" 
                            class="px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                        >
                            <option value="">Semua Semester</option>
                            @for ($i = 1; $i <= 8; $i++)
                                <option value="{{ $i }}">Semester {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode MK</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mata Kuliah</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semester</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($mataKuliahs as $mk)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mk->kode_mk }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mk->nama_mk }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mk->sks }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mk->semester }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $mk->jenis }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $mk->status ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                                {{ $mk->status ? 'Aktif' : 'Non-Aktif' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                            <button wire:click="edit({{ $mk->id }})" class="text-blue-600 hover:text-blue-900">Edit</button>
                                            <button wire:click="openMappingModal({{ $mk->id }})" class="text-purple-600 hover:text-purple-900">Mapping BK</button>
                                            <button wire:click="delete({{ $mk->id }})" class="text-red-600 hover:text-red-900">Hapus</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $mataKuliahs->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit -->
    @if ($isModalOpen)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">{{ $mataKuliahId ? 'Edit Mata Kuliah' : 'Tambah Mata Kuliah' }}</h3>
                    <form wire:submit="save">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kode MK</label>
                            <input type="text" wire:model="kode_mk" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('kode_mk') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Nama Mata Kuliah</label>
                            <input type="text" wire:model="nama_mk" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('nama_mk') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4 flex gap-4">
                            <div class="w-1/2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">SKS</label>
                                <input type="number" wire:model="sks" min="1" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('sks') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="w-1/2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Semester</label>
                                <input type="number" wire:model="semester" min="1" max="8" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('semester') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Jenis</label>
                            <select wire:model="jenis" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="">Pilih Jenis</option>
                                <option value="Teori">Teori</option>
                                <option value="Praktikum">Praktikum</option>
                                <option value="Teori/Praktikum">Teori/Praktikum</option>
                            </select>
                            @error('jenis') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="flex items-center">
                                <input type="checkbox" wire:model="status" class="mr-2">
                                <span class="text-gray-700 text-sm">Aktif</span>
                            </label>
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" wire:click="isModalOpen = false" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Mapping Bahan Kajian -->
    @if ($isMappingModalOpen)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Mapping Bahan Kajian</h3>
                    <form wire:submit="saveMapping">
                        <div class="mb-4 max-h-96 overflow-y-auto">
                            @foreach ($bahanKajians as $bk)
                                <label class="flex items-center mb-2">
                                    <input type="checkbox" wire:model="selectedBahanKajian" value="{{ $bk->id }}" class="mr-2">
                                    <span class="text-sm">{{ $bk->kode_bk }} - {{ $bk->nama_bk }}</span>
                                </label>
                            @endforeach
                        </div>
                        <div class="flex justify-end space-x-2">
                            <button type="button" wire:click="isMappingModalOpen = false" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal Hapus -->
    @if ($isDeleteModalOpen)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Konfirmasi Hapus</h3>
                    <p class="mb-6">Apakah Anda yakin ingin menghapus mata kuliah ini?</p>
                    <div class="flex justify-end space-x-2">
                        <button type="button" wire:click="isDeleteModalOpen = false" class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400">Batal</button>
                        <button type="button" wire:click="confirmDelete" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
