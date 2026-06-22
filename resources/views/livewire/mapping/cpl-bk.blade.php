<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 text-gray-900">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Pemetaan CPL ke Bahan Kajian</h2>
                    <div class="space-x-2">
                        <button wire:click="exportExcel" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                            Export Excel
                        </button>
                        <button wire:click="exportPdf" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                            Export PDF
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider sticky left-0 bg-gray-50 z-10">CPL</th>
                                @foreach ($bahanKajians as $bk)
                                    <th class="px-2 py-2 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $bk->kode_bk }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach ($cpls as $cpl)
                                <tr>
                                    <td class="px-4 py-2 text-sm text-gray-900 font-medium sticky left-0 bg-white z-10">{{ $cpl->kode_cpl }}</td>
                                    @foreach ($bahanKajians as $bk)
                                        <td class="px-2 py-2 text-center">
                                            <input 
                                                type="checkbox" 
                                                wire:model.live="mappings.{{ $cpl->id }}-{{ $bk->id }}.checked"
                                                wire:change="updateMapping({{ $cpl->id }}, {{ $bk->id }})"
                                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                            >
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

