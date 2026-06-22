<?php

namespace App\Exports;

use App\Models\MataKuliah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class MataKuliahExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection()
    {
        return MataKuliah::select('kode_mk', 'nama_mk', 'sks', 'semester', 'jenis', 'status')->get();
    }

    public function headings(): array
    {
        return [
            'Kode MK',
            'Nama Mata Kuliah',
            'SKS',
            'Semester',
            'Jenis',
            'Status',
        ];
    }
}
