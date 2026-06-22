<?php

namespace App\Exports;

use App\Models\Cpl;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class CplBkMappingExport implements FromArray, WithHeadings, ShouldAutoSize
{
    public function array(): array
    {
        $cpls = Cpl::with('bahanKajians')->orderBy('kode_cpl')->get();
        $bahanKajians = \App\Models\BahanKajian::orderBy('kode_bk')->get();

        $data = [];

        // Header row
        $header = ['CPL'];
        foreach ($bahanKajians as $bk) {
            $header[] = $bk->kode_bk;
        }
        $data[] = $header;

        // Data rows
        foreach ($cpls as $cpl) {
            $row = [$cpl->kode_cpl];
            $mappedBkIds = $cpl->bahanKajians->pluck('id')->toArray();
            
            foreach ($bahanKajians as $bk) {
                $row[] = in_array($bk->id, $mappedBkIds) ? '✓' : '';
            }
            $data[] = $row;
        }

        return $data;
    }

    public function headings(): array
    {
        return [];
    }
}
