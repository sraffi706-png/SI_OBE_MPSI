<?php

namespace App\Livewire\Cpl;

use App\Models\Cpl;
use App\Exports\CplExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Maatwebsite\Excel\Facades\Excel;

#[Layout('components.app-layout')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $kategori = '';
    public $kode_cpl, $nama_cpl, $deskripsi, $referensi_sndikti, $status = true;
    public $cplId;
    public $isModalOpen = false;

    protected $rules = [
        'kode_cpl' => 'required|string|max:255|unique:cpls,kode_cpl',
        'kategori' => 'required|string|max:255',
        'referensi_sndikti' => 'nullable|string|max:255',
        'deskripsi' => 'required|string',
        'status' => 'boolean',
    ];

    public function render()
    {
        $cpls = Cpl::when($this->search, function ($query) {
            $query->where('kode_cpl', 'like', '%' . $this->search . '%')
                ->orWhere('deskripsi', 'like', '%' . $this->search . '%');
        })->when($this->kategori, function ($query) {
            $query->where('kategori', $this->kategori);
        })->paginate(10);

        return view('livewire.cpl.index', compact('cpls'));
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
    }

    private function resetInputFields()
    {
        $this->kode_cpl = '';
        $this->kategori = '';
        $this->referensi_sndikti = '';
        $this->deskripsi = '';
        $this->status = true;
        $this->cplId = null;
        $this->resetErrorBag();
    }

    public function store()
    {
        if ($this->cplId) {
            $this->rules['kode_cpl'] = 'required|string|max:255|unique:cpls,kode_cpl,' . $this->cplId;
        }
        $this->validate();

        Cpl::updateOrCreate(
            ['id' => $this->cplId],
            [
                'kode_cpl' => $this->kode_cpl,
                'kategori' => $this->kategori,
                'referensi_sndikti' => $this->referensi_sndikti,
                'deskripsi' => $this->deskripsi,
                'status' => $this->status,
            ]
        );

        session()->flash('message', 
            $this->cplId ? 'CPL updated successfully.' : 'CPL created successfully.'
        );

        $this->closeModal();
        $this->resetInputFields();
    }

    public function edit($id)
    {
        $cpl = Cpl::findOrFail($id);
        $this->cplId = $id;
        $this->kode_cpl = $cpl->kode_cpl;
        $this->kategori = $cpl->kategori;
        $this->referensi_sndikti = $cpl->referensi_sndikti;
        $this->deskripsi = $cpl->deskripsi;
        $this->status = $cpl->status;

        $this->openModal();
    }

    public function delete($id)
    {
        Cpl::find($id)->delete();
        session()->flash('message', 'CPL deleted successfully.');
    }

    public function exportPdf()
    {
        $cpls = Cpl::all();
        $pdf = Pdf::loadView('exports.cpls-pdf', compact('cpls'));
        return response()->streamDownload(fn() => print($pdf->output()), 'cpls.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new CplExport, 'cpls.xlsx');
    }
}
