<div class="container mx-auto px-4 py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Pemetaan CPL terhadap Profil Lulusan</h1>
        <div class="space-x-2">
            <button wire:click="exportPdf" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">Export PDF</button>
            <button wire:click="exportExcel" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Export Excel</button>
        </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode CPL</th>
                    @foreach($profilLulusans as $pl)
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $pl->kode_pl }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($cpls as $cpl)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $cpl->kode_cpl }}</td>
                        @foreach($profilLulusans as $pl)
                            <td class="px-4 py-3 text-center">
                                <div class="flex flex-col items-center gap-2">
                                    <input 
                                        type="checkbox" 
                                        wire:change="updateMapping({{ $cpl->id }}, {{ $pl->id }}, 'checked', $event.target.checked)"
                                        @if(isset($mappings[$cpl->id][$pl->id]['checked']) && $mappings[$cpl->id][$pl->id]['checked']) checked @endif
                                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    >
                                    <input 
                                        type="number" 
                                        step="0.01" 
                                        min="0" 
                                        max="100"
                                        wire:change="updateMapping({{ $cpl->id }}, {{ $pl->id }}, 'bobot', $event.target.value)"
                                        value="{{ $mappings[$cpl->id][$pl->id]['bobot'] ?? 0 }}"
                                        @if(!(isset($mappings[$cpl->id][$pl->id]['checked']) && $mappings[$cpl->id][$pl->id]['checked'])) disabled @endif
                                        class="w-20 px-2 py-1 border rounded text-center text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    >
                                </div>
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
