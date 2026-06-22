<?php

namespace App\Livewire\Mapping;

use App\Models\Cpl;
use App\Models\ProfilLulusan;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

#[Layout('components.app-layout')]
class CplPl extends Component implements FromArray, WithHeadings
{
    public $mappings = [];

    public function mount()
    {
        $this->loadMappings();
    }

    public function loadMappings()
    {
        $cpls = Cpl::all();
        $profilLulusans = ProfilLulusan::all();
        
        foreach ($cpls as $cpl) {
            foreach ($profilLulusans as $pl) {
                $mapping = $cpl->profilLulusans()->where('profil_lulusan_id', $pl->id)->first();
                $this->mappings[$cpl->id][$pl->id] = [
                    'checked' => $mapping ? true : false,
                    'bobot' => $mapping ? $mapping->pivot->bobot : 0
                ];
            }
        }
    }

    public function updateMapping($cplId, $plId, $field, $value)
    {
        if ($field === 'checked') {
            if ($value) {
                Cpl::find($cplId)->profilLulusans()->syncWithoutDetaching([$plId => ['bobot' => $this->mappings[$cplId][$plId]['bobot']]]);
            } else {
                Cpl::find($cplId)->profilLulusans()->detach($plId);
                $this->mappings[$cplId][$plId]['bobot'] = 0;
            }
        } elseif ($field === 'bobot') {
            if (isset($this->mappings[$cplId][$plId]['checked']) && $this->mappings[$cplId][$plId]['checked']) {
                Cpl::find($cplId)->profilLulusans()->syncWithoutDetaching([$plId => ['bobot' => $value]]);
            }
        }
        
        $this->loadMappings();
    }

    public function exportPdf()
    {
        $cpls = Cpl::all();
        $profilLulusans = ProfilLulusan::all();
        
        $pdf = Pdf::loadView('exports.cpl-pl-mapping', compact('cpls', 'profilLulusans'));
        return response()->streamDownload(fn() => print($pdf->output()), 'cpl-pl-mapping.pdf');
    }

    public function exportExcel()
    {
        return Excel::download($this, 'cpl-pl-mapping.xlsx');
    }

    public function array(): array
    {
        $cpls = Cpl::all();
        $profilLulusans = ProfilLulusan::all();
        $data = [];
        
        // Header row
        $header = ['Kode CPL'];
        foreach ($profilLulusans as $pl) {
            $header[] = $pl->kode_pl . ' (Bobot)';
        }
        $data[] = $header;
        
        // Data rows
        foreach ($cpls as $cpl) {
            $row = [$cpl->kode_cpl];
            foreach ($profilLulusans as $pl) {
                $mapping = $cpl->profilLulusans()->where('profil_lulusan_id', $pl->id)->first();
                $row[] = $mapping ? $mapping->pivot->bobot : '-';
            }
            $data[] = $row;
        }
        
        return $data;
    }

    public function headings(): array
    {
        return [];
    }

    public function render()
    {
        return view('livewire.mapping.cpl-pl', [
            'cpls' => Cpl::all(),
            'profilLulusans' => ProfilLulusan::all()
        ]);
    }
}
