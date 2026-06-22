<?php

namespace App\Livewire\BahanKajian;

use App\Models\BahanKajian;
use App\Exports\BahanKajianExport;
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
    public $perPage = 10;
    
    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $bahanKajianId;
    public $kode_bk;
    public $nama_bk;
    public $deskripsi;
    public $status = true;

    protected $rules = [
        'kode_bk' => 'required|string|max:255|unique:bahan_kajians,kode_bk',
        'nama_bk' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'status' => 'boolean',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['bahanKajianId', 'kode_bk', 'nama_bk', 'deskripsi', 'status']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $bahanKajian = BahanKajian::findOrFail($id);
        $this->bahanKajianId = $id;
        $this->kode_bk = $bahanKajian->kode_bk;
        $this->nama_bk = $bahanKajian->nama_bk;
        $this->deskripsi = $bahanKajian->deskripsi;
        $this->status = $bahanKajian->status;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $rules = $this->rules;
        if ($this->bahanKajianId) {
            $rules['kode_bk'] = 'required|string|max:255|unique:bahan_kajians,kode_bk,' . $this->bahanKajianId;
        }
        $this->validate($rules);

        BahanKajian::updateOrCreate(
            ['id' => $this->bahanKajianId],
            [
                'kode_bk' => $this->kode_bk,
                'nama_bk' => $this->nama_bk,
                'deskripsi' => $this->deskripsi,
                'status' => $this->status,
            ]
        );

        $this->isModalOpen = false;
        $this->reset(['bahanKajianId', 'kode_bk', 'nama_bk', 'deskripsi', 'status']);
        session()->flash('message', $this->bahanKajianId ? 'Bahan Kajian berhasil diperbarui!' : 'Bahan Kajian berhasil ditambahkan!');
    }

    public function delete($id)
    {
        $this->bahanKajianId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        BahanKajian::findOrFail($this->bahanKajianId)->delete();
        $this->isDeleteModalOpen = false;
        $this->bahanKajianId = null;
        session()->flash('message', 'Bahan Kajian berhasil dihapus!');
    }

    public function exportExcel()
    {
        return Excel::download(new BahanKajianExport, 'bahan_kajian.xlsx');
    }

    public function exportPdf()
    {
        $bahanKajians = BahanKajian::where('kode_bk', 'like', '%' . $this->search . '%')
            ->orWhere('nama_bk', 'like', '%' . $this->search . '%')
            ->get();
        $pdf = Pdf::loadView('livewire.bahan-kajian.pdf-export', compact('bahanKajians'));
        return response()->streamDownload(fn() => print($pdf->output()), 'bahan_kajian.pdf');
    }

    public function render()
    {
        $bahanKajians = BahanKajian::where('kode_bk', 'like', '%' . $this->search . '%')
            ->orWhere('nama_bk', 'like', '%' . $this->search . '%')
            ->orderBy('kode_bk')
            ->paginate($this->perPage);

        return view('livewire.bahan-kajian.index', compact('bahanKajians'));
    }
}
