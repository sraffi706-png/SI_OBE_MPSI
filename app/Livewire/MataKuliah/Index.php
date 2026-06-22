<?php

namespace App\Livewire\MataKuliah;

use App\Models\MataKuliah;
use App\Models\BahanKajian;
use App\Exports\MataKuliahExport;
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
    public $filterSemester = '';

    public $isModalOpen = false;
    public $isDeleteModalOpen = false;
    public $isMappingModalOpen = false;
    public $mataKuliahId;
    public $kode_mk;
    public $nama_mk;
    public $sks;
    public $semester;
    public $jenis;
    public $status = true;
    public $selectedBahanKajian = [];

    protected $rules = [
        'kode_mk' => 'required|string|max:255|unique:mata_kuliahs,kode_mk',
        'nama_mk' => 'required|string|max:255',
        'sks' => 'required|integer|min:1',
        'semester' => 'required|integer|min:1',
        'jenis' => 'required|string|in:Teori,Praktikum,Teori/Praktikum',
        'status' => 'boolean',
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterSemester()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetValidation();
        $this->reset(['mataKuliahId', 'kode_mk', 'nama_mk', 'sks', 'semester', 'jenis', 'status']);
        $this->isModalOpen = true;
    }

    public function edit($id)
    {
        $mataKuliah = MataKuliah::findOrFail($id);
        $this->mataKuliahId = $id;
        $this->kode_mk = $mataKuliah->kode_mk;
        $this->nama_mk = $mataKuliah->nama_mk;
        $this->sks = $mataKuliah->sks;
        $this->semester = $mataKuliah->semester;
        $this->jenis = $mataKuliah->jenis;
        $this->status = $mataKuliah->status;
        $this->isModalOpen = true;
    }

    public function save()
    {
        $rules = $this->rules;
        if ($this->mataKuliahId) {
            $rules['kode_mk'] = 'required|string|max:255|unique:mata_kuliahs,kode_mk,' . $this->mataKuliahId;
        }
        $this->validate($rules);

        MataKuliah::updateOrCreate(
            ['id' => $this->mataKuliahId],
            [
                'kode_mk' => $this->kode_mk,
                'nama_mk' => $this->nama_mk,
                'sks' => $this->sks,
                'semester' => $this->semester,
                'jenis' => $this->jenis,
                'status' => $this->status,
            ]
        );

        $this->isModalOpen = false;
        $this->reset(['mataKuliahId', 'kode_mk', 'nama_mk', 'sks', 'semester', 'jenis', 'status']);
        session()->flash('message', $this->mataKuliahId ? 'Mata Kuliah berhasil diperbarui!' : 'Mata Kuliah berhasil ditambahkan!');
    }

    public function openMappingModal($id)
    {
        $this->mataKuliahId = $id;
        $mataKuliah = MataKuliah::findOrFail($id);
        $this->selectedBahanKajian = $mataKuliah->bahanKajians->pluck('id')->toArray();
        $this->isMappingModalOpen = true;
    }

    public function saveMapping()
    {
        $mataKuliah = MataKuliah::findOrFail($this->mataKuliahId);
        $mataKuliah->bahanKajians()->sync($this->selectedBahanKajian);
        $this->isMappingModalOpen = false;
        $this->selectedBahanKajian = [];
        $this->mataKuliahId = null;
        session()->flash('message', 'Pemetaan Bahan Kajian berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->mataKuliahId = $id;
        $this->isDeleteModalOpen = true;
    }

    public function confirmDelete()
    {
        MataKuliah::findOrFail($this->mataKuliahId)->delete();
        $this->isDeleteModalOpen = false;
        $this->mataKuliahId = null;
        session()->flash('message', 'Mata Kuliah berhasil dihapus!');
    }

    public function exportExcel()
    {
        return Excel::download(new MataKuliahExport, 'mata_kuliah.xlsx');
    }

    public function exportPdf()
    {
        $query = MataKuliah::query();
        if ($this->search) {
            $query->where('kode_mk', 'like', '%' . $this->search . '%')
                  ->orWhere('nama_mk', 'like', '%' . $this->search . '%');
        }
        if ($this->filterSemester) {
            $query->where('semester', $this->filterSemester);
        }
        $mataKuliahs = $query->orderBy('semester')->orderBy('kode_mk')->get();
        
        $pdf = Pdf::loadView('livewire.mata-kuliah.pdf-export', compact('mataKuliahs'));
        return response()->streamDownload(fn() => print($pdf->output()), 'mata_kuliah.pdf');
    }

    public function render()
    {
        $query = MataKuliah::query();
        if ($this->search) {
            $query->where('kode_mk', 'like', '%' . $this->search . '%')
                  ->orWhere('nama_mk', 'like', '%' . $this->search . '%');
        }
        if ($this->filterSemester) {
            $query->where('semester', $this->filterSemester);
        }
        $mataKuliahs = $query->orderBy('semester')->orderBy('kode_mk')->paginate($this->perPage);
        
        $bahanKajians = BahanKajian::all();
        
        return view('livewire.mata-kuliah.index', compact('mataKuliahs', 'bahanKajians'));
    }
}
