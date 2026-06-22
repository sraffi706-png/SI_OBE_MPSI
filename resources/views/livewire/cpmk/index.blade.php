<div>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">CPMK (Capaian Pembelajaran Mata Kuliah)</h2>

                    @if (session('message'))
                        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ session('message') }}
                        </div>
                    @endif

                    <!-- Pilih Mata Kuliah -->
                    <div class="mb-6">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Pilih Mata Kuliah</label>
                        <select wire:model.live="selectedMataKuliahId" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Mata Kuliah --</option>
                            @foreach ($mataKuliahs as $mk)
                                <option value="{{ $mk->id }}">{{ $mk->kode_mk }} - {{ $mk->nama_mk }}</option>
                            @endforeach
                        </select>
                    </div>

                    @if ($selectedMataKuliahId)
                        <div class="flex justify-end mb-4">
                            <button wire:click="openModal" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                Tambah CPMK
                            </button>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode CPMK</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bobot</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Target</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">CPL Terkait</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($cpmks as $cpmk)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $cpmk->kode_cpmk }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">{{ Str::limit($cpmk->deskripsi, 50) }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $cpmk->bobot }}%</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $cpmk->target }}</td>
                                            <td class="px-6 py-4 text-sm text-gray-900">
                                                @foreach ($cpmk->cpls as $cpl)
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800 mr-1">{{ $cpl->kode_cpl }}</span>
                                                @endforeach
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                                <button wire:click="edit({{ $cpmk->id }})" class="text-blue-600 hover:text-blue-900">Edit</button>
                                                <button wire:click="openMappingModal({{ $cpmk->id }})" class="text-purple-600 hover:text-purple-900">Mapping CPL</button>
                                                <button wire:click="delete({{ $cpmk->id }})" class="text-red-600 hover:text-red-900">Hapus</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah/Edit CPMK -->
    @if ($isModalOpen)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">{{ $cpmkId ? 'Edit CPMK' : 'Tambah CPMK' }}</h3>
                    <form wire:submit="save">
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Kode CPMK</label>
                            <input type="text" wire:model="kode_cpmk" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            @error('kode_cpmk') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-700 text-sm font-bold mb-2">Deskripsi</label>
                            <textarea wire:model="deskripsi" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="3"></textarea>
                            @error('deskripsi') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4 flex gap-4">
                            <div class="w-1/2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Bobot (%)</label>
                                <input type="number" wire:model="bobot" min="0" max="100" step="0.01" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('bobot') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
                            <div class="w-1/2">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Target</label>
                                <input type="text" wire:model="target" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @error('target') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                            </div>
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

    <!-- Modal Mapping CPL -->
    @if ($isMappingModalOpen)
        <div class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4">
                <div class="p-6">
                    <h3 class="text-lg font-bold mb-4">Mapping CPL</h3>
                    <form wire:submit="saveMapping">
                        <div class="mb-4 max-h-96 overflow-y-auto">
                            @foreach ($cpls as $cpl)
                                <label class="flex items-center mb-2">
                                    <input type="checkbox" wire:model="selectedCpls" value="{{ $cpl->id }}" class="mr-2">
                                    <span class="text-sm">{{ $cpl->kode_cpl }} - {{ Str::limit($cpl->deskripsi, 50) }}</span>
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
</div>
