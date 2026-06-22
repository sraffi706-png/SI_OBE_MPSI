<?php

namespace App\Exports;

use App\Models\BahanKajian;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BahanKajianExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return BahanKajian::select('kode_bk', 'nama_bk', 'deskripsi', 'status')->get();
    }

    public function headings(): array
    {
        return [
            'Kode BK',
            'Nama Bahan Kajian',
            'Deskripsi',
            'Status',
        ];
    }
}
