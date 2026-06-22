<?php

namespace App\Livewire\Mapping;

use App\Models\Cpl;
use App\Models\BahanKajian;
use App\Exports\CplBkMappingExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('components.app-layout')]
class CplBk extends Component
{
    public $mappings = [];

    public function mount()
    {
        $this->loadMappings();
    }

    public function loadMappings()
    {
        $cpls = Cpl::with('bahanKajians')->orderBy('kode_cpl')->get();
        $bahanKajians = BahanKajian::orderBy('kode_bk')->get();

        $this->mappings = [];

        foreach ($cpls as $cpl) {
            foreach ($bahanKajians as $bk) {
                $this->mappings["{$cpl->id}-{$bk->id}"] = [
                    'checked' => $cpl->bahanKajians->contains($bk->id),
                ];
            }
        }
    }

    public function updateMapping($cplId, $bkId)
    {
        $cpl = Cpl::find($cplId);
        $key = "{$cplId}-{$bkId}";
        
        if ($this->mappings[$key]['checked']) {
            $cpl->bahanKajians()->syncWithoutDetaching([$bkId]);
        } else {
            $cpl->bahanKajians()->detach($bkId);
        }
    }

    public function exportExcel()
    {
        return Excel::download(new CplBkMappingExport, 'cpl-bk-mapping.xlsx');
    }

    public function exportPdf()
    {
        $cpls = Cpl::with('bahanKajians')->orderBy('kode_cpl')->get();
        $bahanKajians = BahanKajian::orderBy('kode_bk')->get();
        
        $pdf = Pdf::loadView('exports.cpl-bk-mapping', compact('cpls', 'bahanKajians'));
        return response()->streamDownload(fn() => print($pdf->output()), 'cpl-bk-mapping.pdf');
    }

    public function render()
    {
        $cpls = Cpl::orderBy('kode_cpl')->get();
        $bahanKajians = BahanKajian::orderBy('kode_bk')->get();

        return view('livewire.mapping.cpl-bk', compact('cpls', 'bahanKajians'));
    }
}

