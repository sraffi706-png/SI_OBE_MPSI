<?php

namespace App\Exports;

use App\Models\Cpl;
use Maatwebsite\Excel\Concerns\FromCollection;

class CplExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Cpl::all();
    }
}
